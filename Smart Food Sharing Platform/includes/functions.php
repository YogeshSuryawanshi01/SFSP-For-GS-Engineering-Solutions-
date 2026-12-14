<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Session expired. Reload and try again.'); } }
function me(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array { if (!me()) { header('Location: ?page=login'); exit; } return me(); }
function require_role(string ...$roles): array { $u=require_login(); if (!in_array($u['role'],$roles,true)) { http_response_code(403); exit('Access denied.'); } return $u; }
function flash(string $msg, string $kind='success'): void { $_SESSION['flash']=['msg'=>$msg,'kind'=>$kind]; }
function log_action(PDO $pdo, ?int $uid, string $action, ?string $entity=null, ?int $entityId=null): void { $s=$pdo->prepare('INSERT INTO activity_logs(user_id,action,entity_type,entity_id,ip_address) VALUES(?,?,?,?,?)'); $s->execute([$uid,$action,$entity,$entityId,$_SERVER['REMOTE_ADDR']??null]); }
function notify(PDO $pdo,int $uid,string $title,string $body,?string $url=null): void { $pdo->prepare('INSERT INTO notifications(user_id,title,body,action_url) VALUES(?,?,?,?)')->execute([$uid,$title,$body,$url]); }
function go(string $page): never { header('Location: ?page='.rawurlencode($page)); exit; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf()).'">'; }
function current_page(): string { return (string)($_GET['page'] ?? 'home'); }
