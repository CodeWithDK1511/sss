<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d, $s=200){http_response_code($s);echo json_encode($d);exit;}
function role_in(...$r){return isset($_SESSION['role']) && in_array($_SESSION['role'],$r,true);}
function require_role(...$r){ if(!role_in(...$r)) json_response(['error'=>'Forbidden'],403); }
function require_post_csrf(){ if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST') json_response(['error'=>'Method Not Allowed'],405);
  $t=$_SERVER['HTTP_X_CSRF_TOKEN']??''; if(!$t||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$t)) json_response(['error'=>'Invalid CSRF'],419);}
function body_json(){ $raw=file_get_contents('php://input')?:''; $d=json_decode($raw,true); return is_array($d)?$d:[]; }

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
  // Search and list visitors (name/phone, type)
  $q = trim((string)($_GET['q'] ?? ''));
  $type = $_GET['type'] ?? '';
  $where = [];
  $args = [];
  if ($q !== '') { $where[] = '(v.full_name LIKE ? OR v.phone LIKE ?)'; $args[]="%$q%"; $args[]="%$q%"; }
  if ($type !== '') { $where[] = 'vt.name = ?'; $args[] = $type; }
  $sql = "SELECT v.visitor_id, v.full_name, v.phone, v.id_proof_type, v.id_proof_no,
                 vt.name AS visitor_type, v.security_code, v.is_blocked, v.created_at
          FROM visitors v
          JOIN visitor_types vt ON vt.visitor_type_id = v.visitor_type_id";
  if ($where) $sql .= ' WHERE '.implode(' AND ',$where);
  $sql .= ' ORDER BY v.created_at DESC LIMIT 200';
  $st = pdo()->prepare($sql);
  $st->execute($args);
  json_response(['items'=>$st->fetchAll()]);
}

if ($method === 'POST') {
  require_post_csrf();
  $data = body_json();
  $action = $data['action'] ?? '';

  if ($action === 'create') {
    require_role('ADMIN','SUPERVISOR');
    $name = trim((string)($data['full_name'] ?? ''));
    $phone = trim((string)($data['phone'] ?? ''));
    $id_type = trim((string)($data['id_proof_type'] ?? ''));
    $id_no = trim((string)($data['id_proof_no'] ?? ''));
    $vtype = strtoupper(trim((string)($data['visitor_type'] ?? 'NORMAL')));
    $scode = trim((string)($data['security_code'] ?? ''));

    if ($name === '') json_response(['error'=>'full_name required'],422);
    // Map type to id
    $vt = pdo()->prepare('SELECT visitor_type_id FROM visitor_types WHERE name = ?');
    $vt->execute([$vtype]);
    $row = $vt->fetch();
    if (!$row) json_response(['error'=>'Invalid visitor_type'],422);
    $vtid = (int)$row['visitor_type_id'];

    $st = pdo()->prepare('INSERT INTO visitors (full_name, phone, id_proof_type, id_proof_no, visitor_type_id, security_code, is_blocked, created_at)
                          VALUES (?,?,?,?,?,?,0,NOW())');
    $st->execute([$name,$phone,$id_type,$id_no,$vtid,$scode ?: null]);
    json_response(['ok'=>true,'visitor_id'=>(int)pdo()->lastInsertId()]);
  }

  if ($action === 'block' || $action === 'unblock') {
    require_role('ADMIN','SUPERVISOR');
    $id = (int)($data['visitor_id'] ?? 0);
    if ($id<=0) json_response(['error'=>'visitor_id required'],422);
    $st = pdo()->prepare('UPDATE visitors SET is_blocked = ? WHERE visitor_id = ?');
    $st->execute([$action==='block'?1:0,$id]);
    json_response(['ok'=>true]);
  }

  json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Not Found'],404);
