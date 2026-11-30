<?php
$menu = ["Kopi Susu" => 18000, "Americano" => 15000, "Matcha Latte" => 22000, "Teh Tarik" => 14000];
$ukuran = ["Small" => 0, "Medium" => 3000, "Large" => 6000];
$topping = ["Boba" => 5000, "Whipped Cream" => 4000, "Extra Shot" => 6000];

$error = "";
$hasil = null;
$nama = $_POST["nama"] ?? "";
$jumlah = $_POST["jumlah"] ?? "1";
$pilih_menu = $_POST["menu"] ?? "Kopi Susu";
$pilih_ukuran = $_POST["ukuran"] ?? "Small";
$pilih_topping = $_POST["topping"] ?? [];

function hitung($menu, $ukuran, $topping, $pilih_menu, $pilih_ukuran, $pilih_topping, $jumlah) {
    $harga = $menu[$pilih_menu] + $ukuran[$pilih_ukuran];
    foreach ($pilih_topping as $t) {
        $harga += $topping[$t];
    }
    $subtotal = $harga * $jumlah;
    $diskon = ($jumlah >= 5) ? $subtotal * 0.10 : 0;
    return [$harga, $subtotal, $diskon, $subtotal - $diskon];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (trim($nama) === "") {
        $error = "Nama pemesan wajib diisi.";
    } elseif (!ctype_digit($jumlah) || (int)$jumlah < 1 || (int)$jumlah > 20) {
        $error = "Jumlah harus berupa angka 1 sampai 20.";
    } else {
        $hasil = hitung($menu, $ukuran, $topping, $pilih_menu, $pilih_ukuran, $pilih_topping, (int)$jumlah);
    }
}
function rp($n) { return "Rp " . number_format($n, 0, ",", "."); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir Kafe Kelompok08</title>
<style>
  body { font-family: Arial, sans-serif; background: #f3e9dc; margin: 0; padding: 24px; }
  .card { max-width: 420px; margin: auto; background: #fff; border-radius: 10px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
  h2 { text-align: center; color: #5b3a29; margin-top: 0; }
  label { display: block; margin-top: 12px; font-weight: bold; }
  input[type=text], input[type=number], select { width: 100%; padding: 8px; box-sizing: border-box; margin-top: 4px; }
  .inline label { display: inline; font-weight: normal; margin-right: 12px; }
  button { margin-top: 16px; width: 100%; padding: 10px; background: #5b3a29; color: #fff; border: 0; border-radius: 6px; font-size: 15px; cursor: pointer; }
  .error { background: #fdd; color: #a00; padding: 8px; border-radius: 6px; margin-top: 12px; }
  .hasil { background: #e8f5e9; padding: 10px; border-radius: 6px; margin-top: 14px; }
  .wm { text-align: center; color: #999; font-size: 12px; margin-top: 16px; }
</style>
</head>
<body>
<div class="card">
  <h2>Kasir Kafe</h2>
  <form method="post">
    <label>Nama Pemesan</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>">

    <label>Menu</label>
    <select name="menu">
      <?php foreach ($menu as $m => $h): ?>
        <option value="<?= $m ?>" <?= $m === $pilih_menu ? "selected" : "" ?>><?= $m ?> (<?= rp($h) ?>)</option>
      <?php endforeach; ?>
    </select>

    <label>Ukuran</label>
    <div class="inline">
      <?php foreach ($ukuran as $u => $h): ?>
        <label><input type="radio" name="ukuran" value="<?= $u ?>" <?= $u === $pilih_ukuran ? "checked" : "" ?>> <?= $u ?></label>
      <?php endforeach; ?>
    </div>

    <label>Topping</label>
    <div class="inline">
      <?php foreach ($topping as $t => $h): ?>
        <label><input type="checkbox" name="topping[]" value="<?= $t ?>" <?= in_array($t, $pilih_topping) ? "checked" : "" ?>> <?= $t ?></label>
      <?php endforeach; ?>
    </div>

    <label>Jumlah (1-20)</label>
    <input type="number" name="jumlah" value="<?= htmlspecialchars($jumlah) ?>">

    <button type="submit">Hitung Total</button>
  </form>

  <?php if ($error): ?>
    <div class="error"><?= $error ?></div>
  <?php elseif ($hasil): ?>
    <div class="hasil">
      <b>Pemesan:</b> <?= htmlspecialchars($nama) ?><br>
      <b>Pesanan:</b> <?= $jumlah ?> x <?= $pilih_menu ?> (<?= $pilih_ukuran ?>)<br>
      <b>Topping:</b> <?= $pilih_topping ? implode(", ", $pilih_topping) : "-" ?><br>
      <b>Harga per item:</b> <?= rp($hasil[0]) ?><br>
      <b>Subtotal:</b> <?= rp($hasil[1]) ?><br>
      <b>Diskon (10% jika &ge; 5 item):</b> <?= rp($hasil[2]) ?><br>
      <b>Total Bayar:</b> <?= rp($hasil[3]) ?>
    </div>
  <?php endif; ?>
  <div class="wm">Kelompok08</div>
</div>
</body>
</html>