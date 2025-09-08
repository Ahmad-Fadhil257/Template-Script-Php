<?php include "./template/header.php"; ?> 

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <div class="card-header">
          <h3 class="card-title">Data Stok</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Lokasi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>S001</td>
                <td>Nasi Goreng</td>
                <td>20</td>
                <td>Gudang 1</td>
              </tr>
              <tr>
                <td>S002</td>
                <td>Teh Botol</td>
                <td>50</td>
                <td>Gudang 2</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include "./template/footer.php"; ?>
