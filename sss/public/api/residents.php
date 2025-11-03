<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function require_role(...$r){ if(!isset($_SESSION['role'])||!in_array($_SESSION['role'],$r,true)) json_response(['error'=>'Forbidden'],403);}
function require_post_csrf(){ if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST') json_response(['error'=>'Method Not Allowed'],405);
  $t=$_SERVER['HTTP_X_CSRF_TOKEN']??''; if(!$t||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$t)) json_response(['error'=>'Invalid CSRF'],419);}
function body_json(){ $raw=file_get_contents('php://input')?:''; $d=json_decode($raw,true); return is_array($d)?$d:[]; }

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
  require_role('ADMIN');
  $q = trim((string)($_GET['q'] ?? ''));
  $where = []; $args=[];
  if ($q!==''){ $where[]='(r.first_name LIKE ? OR r.last_name LIKE ? OR r.phone LIKE ? OR r.email LIKE ?)'; for($i=0;$i<4;$i++) $args[]="%$q%"; }
  $sql = "SELECT r.resident_id, r.first_name, r.last_name, r.phone, r.email, r.is_owner, r.status,
                 fr.flat_id, f.flat_number, f.building_id, b.name AS building_name
          FROM residents r
          LEFT JOIN flat_residents fr ON fr.resident_id = r.resident_id AND (fr.end_date IS NULL OR fr.end_date >= CURDATE())
          LEFT JOIN flats f ON f.flat_id = fr.flat_id
          LEFT JOIN buildings b ON b.building_id = f.building_id";
  if ($where) $sql.=' WHERE '.implode(' AND ',$where);
  $sql.=' ORDER BY r.created_at DESC LIMIT 200';
  $st = pdo()->prepare($sql); $st->execute($args);
  json_response(['items'=>$st->fetchAll()]);
}

if ($method === 'POST') {
  require_post_csrf();
  require_role('ADMIN');
  $d = body_json();
  $first = trim((string)($d['first_name'] ?? ''));
  $last = trim((string)($d['last_name'] ?? ''));
  $phone = trim((string)($d['phone'] ?? ''));
  $email = trim((string)($d['email'] ?? ''));
  $is_owner = (int)!!($d['is_owner'] ?? 0);
  $flat_id = isset($d['flat_id']) ? (int)$d['flat_id'] : 0;
  if ($first==='' || $phone==='') json_response(['error'=>'first_name and phone required'],422);

  $ins = pdo()->prepare("INSERT INTO residents (first_name, last_name, phone, email, is_owner, status, created_at)
                         VALUES (?,?,?,?,?, 'ACTIVE', NOW())");
  $ins->execute([$first,$last ?: null,$phone,$email ?: null,$is_owner]);
  $rid = (int)pdo()->lastInsertId();

  if ($flat_id>0) {
    $link = pdo()->prepare("INSERT INTO flat_residents (flat_id, resident_id, is_primary, start_date)
                            VALUES (?,?,?, CURDATE())");
    $link->execute([$flat_id, $rid, 1]);
  }

  json_response(['ok'=>true,'resident_id'=>$rid]);
}

json_response(['error'=>'Not Found'],404);
