<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<!-- Table with stripped rows -->
  <table class="table datatable">
    <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Nama Produk</th>
            <th scope="col">Harga</th>
            <th scope="col">Stok</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="row">1</th>
            <td>Baju</td>
            <td>Rp 100.000</td>
            <td>10</td>
            <td><a href="#" class="btn btn-primary">Tambah ke Keranjang</a></td>
        </tr>
        <tr>
            <th scope="row">2</th>
            <td>Celana</td>
            <td>Rp 100.000</td>
            <td>10</td>
            <td><a href="#" class="btn btn-primary">Tambah ke Keranjang</a></td>
        </tr>
        <tr>
            <th scope="row">3</th>
            <td>Sepatu</td>
            <td>Rp 100.000</td>
            <td>10</td>
            <td><a href="#" class="btn btn-primary">Tambah ke Keranjang</a></td>
        </tr>
        <tr>
            <th scope="row">4</th>
            <td>Topi</td>
            <td>Rp 100.000</td>
            <td>10</td>
            <td><a href="#" class="btn btn-primary">Tambah ke Keranjang</a></td>
        </tr>
        <tr>
            <th scope="row">5</th>
            <td>Kaos Kaki</td>
            <td>Rp 100.000</td>
            <td>10</td>
            <td><a href="#" class="btn btn-primary">Tambah ke Keranjang</a></td>
        </tr>
    </tbody>
  </table>
<!-- End Table with stripped rows -->

<?= $this->endSection() ?>