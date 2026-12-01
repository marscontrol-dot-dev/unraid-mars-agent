<?php
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=UTF-8');
function finishAction(int $status, string $message): void {
    http_response_code($status);
    echo '<p role="status">', htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), '</p><a href="/Settings/MarsAgent">Return to MARS Agent</a>';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    finishAction(405, 'Use the MARS Agent settings page.');
}
// Unraid's PHP pre-handler rejects invalid POSTs and consumes the validated token.
$nativeGuard = realpath('/usr/local/emhttp/webGui/include/local_prepend.php');
if ($nativeGuard === false || !in_array($nativeGuard, get_included_files(), true)) {
    finishAction(403, 'Unraid WebGUI request protection is unavailable.');
}
$action = $_POST['action'] ?? null;
if (!in_array($action, ['setup', 'pair', 'start', 'stop', 'check', 'upgrade', 'upgrade-now', 'upgrade-cancel'], true)) finishAction(400, 'Unknown worker action.');
$input = '';
if ($action === 'setup' || $action === 'pair') {
    foreach (['share', 'code', 'key'] as $field) {
        $value = ($action === 'pair' && $field === 'code') ? '' : ($_POST[$field] ?? ($field === 'key' ? '' : null));
        if (!is_string($value) || (($field === 'share' || ($field === 'code' && $action === 'setup')) && $value === '') || strlen($value) > 4096 || strpbrk($value, "\r\n\0") !== false) {
            finishAction(400, 'Invalid setup field.');
        }
        $input .= ($field === 'key' ? trim($value) : $value) . "\n";
    }
}
$proc = proc_open([__DIR__ . '/service', $action], [0 => ['pipe','r'], 1 => ['pipe','w'], 2 => ['redirect',1]], $pipes);
if (!is_resource($proc)) finishAction(500, 'Could not invoke the worker service.');
fwrite($pipes[0], $input); fclose($pipes[0]);
$output = stream_get_contents($pipes[1]); fclose($pipes[1]);
$result = proc_close($proc);
if ($result === 0 && $action === 'pair') {
    $ticket = json_decode(file_get_contents('/run/mars-worker/pairing.json'), true);
    $id = $ticket['requestId'] ?? '';
    $url = $ticket['verificationUri'] ?? '';
    if (!is_string($id) || !preg_match('/^[a-f0-9-]{36}$/D', $id) || !in_array($url, ["https://dev-dashboard.marscontrol.dev/device-auth?workerPairing=$id", "https://dashboard.marscontrol.dev/device-auth?workerPairing=$id"], true)) finishAction(502, 'Invalid dashboard registration URL.');
    header('Referrer-Policy: no-referrer');
    header('Location: ' . $url, true, 303);
    exit;
}
if (in_array($action, ['start', 'stop', 'check', 'upgrade', 'upgrade-now', 'upgrade-cancel'], true)) {
    if ($result !== 0) syslog(LOG_ERR, 'mars-worker: ' . trim($output));
    $outcome = $result === 0 ? 'ok' : 'failed';
    if ($result === 0 && trim($output) === 'upgrade-switched') $outcome = 'switched';
    header('Location: /Settings/MarsAgent?operation=' . $action . '&result=' . $outcome, true, 303);
    exit;
}
finishAction($result === 0 ? 200 : 422, $output !== '' ? $output : ($result === 0 ? 'Request completed.' : 'Request failed. Check worker status.'));
