<?php
session_start();


$daftar_harga = [
    'BU01' => 50000,
    'BU02' => 100000,
    'BU03' => 25000,
    'BU04' => 15000
];

if (isset($_POST['tambah'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = (int) $_POST['jumlah'];

    if (!isset($_SESSION['cart'][$id_produk])) {
        $_SESSION['cart'][$id_produk] = $jumlah;
    } else {
        $_SESSION['cart'][$id_produk] += $jumlah;
    }
}

if (isset($_POST['reset'])) {
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
</head>
<body>

    <h3>Produk masuk ke Keranjang</h3>
    <form method="post">
        ID Produk:
        <select name="id_produk">
            
            <option value="BU01">BU01 (Rp50.000)</option>
            <option value="BU02">BU02 (Rp100.000)</option>
            <option value="BU03">BU03 (Rp25.000)</option>
            <option value="BU04">BU04 (Rp15.000)</option>
        </select>

        Jumlah:
        <input type="number" name="jumlah" value="1" min="1" required>

        <button type="submit" name="tambah">Tambah</button>
        <button type="submit" name="reset">Kosongkan</button>
    </form>

    <hr>

    <h3>Isi Keranjang (cart.php)</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Produk</th>
            <th>Harga Satuan</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $total_harga = 0;

        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $jml) {
                
                if (isset($daftar_harga[$id])) {
                    $harga = $daftar_harga[$id];
                    $subtotal = $harga * $jml;
                    $total_harga += $subtotal;
        ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td>Rp<?php echo $harga; ?></td>
                        <td><?php echo $jml; ?></td>
                        <td>Rp<?php echo $subtotal; ?></td>
                    </tr>
        <?php
                }
            }
        ?>
            <tr>
                <td colspan="3" align="right"><strong>Total Harga</strong></td>
                <td><strong>Rp<?php echo $total_harga; ?></strong></td>
            </tr>
        <?php
        } else {
        ?>
            <tr>
                <td colspan="4" align="center">Keranjang masih kosong.</td>
            </tr>
        <?php
        }
        ?>
    </table>

</body>
</html>
