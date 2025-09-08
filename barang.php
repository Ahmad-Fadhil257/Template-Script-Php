<?php include "./template/header.php"; ?> 

<div class="content-wrapper">>
  <section class="content">
    <div class="container-fluid">
      <div class="card card-success">
        <div class="card-header">
          <h3 class="card-title">Data Barang</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Satuan</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>B001</td>
                <td>Nasi Goreng</td>
                <td>Makanan</td>
                <td>20000</td>
                <td>Porsi</td>
              </tr>
              <tr>
                <td>B002</td>
                <td>Teh Botol</td>
                <td>Minuman</td>
                <td>5000</td>
                <td>Botol</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include "./template/footer.php"; ?>
