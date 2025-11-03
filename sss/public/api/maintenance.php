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
  // Scope by role: Resident -> only their flats; Supervisor/Admin -> all or by building
  $where = []; $args = [];
  if (($_SESSION['role'] ?? '') === 'RESIDENT' && !empty($_SESSION['resident_id'])) {
    $where[] = 'm.flat_id IN (SELECT fr.flat_id FROM flat_residents fr WHERE fr.resident_id = ? AND (fr.end_date IS NULL OR fr.end_date >= CURDATE()))';
    $args[] = (int)$_SESSION['resident_id'];
  } elseif (($_SESSION['role'] ?? '') === 'SUPERVISOR') {
    // optional filter by building_id
    $b = isset($_GET['building_id']) ? (int)$_GET['building_id'] : 0;
    if ($b>0){ $where[]='f.building_id = ?'; $args[]=$b; }
  } else {
    require_role('ADMIN','SUPERVISOR');
  }
  if (isset($_GET['due'])) {
    $where[] = 'm.is_due = ?';
    $args[] = ((int)$_GET['due']) ? 1 : 0;
  }

  $sql = "SELECT m.maintenance_id, m.flat_id, f.flat_number, f.building_id, b.name AS building_name,
                 m.bill_month, m.amount, m.is_due, m.due_date, m.paid_amount, m.payment_date,
                 m.payment_mode, m.reference_no, m.notes
          FROM maintenance m
          JOIN flats f ON f.flat_id = m.flat_id
          JOIN buildings b ON b.building_id = f.building_id";
  if ($where) $sql .= ' WHERE '.implode(' AND ',$where);
  $sql .= ' ORDER BY m.bill_month DESC, m.flat_id ASC LIMIT 500';
  $st = pdo()->prepare($sql); $st->execute($args);
  json_response(['items'=>$st->fetchAll()]);
}

if ($method === 'POST') {
  require_post_csrf();
  $d = body_json();
  $action = $d['action'] ?? '';

  if ($action === 'mark_paid') {
    require_role('ADMIN','SUPERVISOR','RESIDENT');
    $id = (int)($d['maintenance_id'] ?? 0);
    $amount = (float)($d['paid_amount'] ?? 0);
    $mode = in_array(($d['payment_mode'] ?? ''), ['CASH','UPI','CARD','NETBANKING'], true) ? $d['payment_mode'] : null;
    $ref = trim((string)($d['reference_no'] ?? ''));
    if ($id<=0 || $amount<=0 || !$mode) json_response(['error'=>'maintenance_id, paid_amount, payment_mode required'],422);

    // Optional: for residents, ensure the bill belongs to their flat(s)
    if (($_SESSION['role'] ?? '') === 'RESIDENT') {
      $own = pdo()->prepare("SELECT 1 FROM maintenance m
        JOIN flat_residents fr ON fr.flat_id = m.flat_id
        WHERE m.maintenance_id = ? AND fr.resident_id = ? AND (fr.end_date IS NULL OR fr.end_date >= CURDATE())");
      $own->execute([$id,(int)$_SESSION['resident_id']]);
      if (!$own->fetch()) json_response(['error'=>'Not your bill'],403);
    }

    $u = pdo()->prepare("UPDATE maintenance
                         SET paid_amount = ?, payment_date = CURDATE(), payment_mode = ?, reference_no = ?, is_due = 0
                         WHERE maintenance_id = ?");
    $u->execute([$amount,$mode,$ref ?: null,$id]);
    json_response(['ok'=>true]);
  }

  json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Not Found'],404);
