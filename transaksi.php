<?php
include('template/header.php')
?>
<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row g-4">
        <!--begin::Col-->
        <div class="col-md-12">
          <!--begin::Quick Example-->
          <div class="card card-primary card-outline mb-4">
            <!--begin::Header-->
            <div class="card-header">
              <div class="card-title">Data Pembelian</div>
            </div>
            <!--end::Header-->
            <!--begin::Form-->
            <form class="needs-validation" novalidate>
              <!--begin::Body-->
              <div class="card-body">
                <!--begin::Row-->
                <div class="row g-3">
                  <!--begin::Col-->
                  <div class="col-md-6">
                    <div class="row mb-3">
                      <label for="inputEmail3" class="col-sm-3 col-form-label">No. Nota:</label>
                      <div class="col-sm-9">
                        <input type="email" class="form-control" id="inputEmail3" placeholder="0001" />
                      </div>
                    </div>
                  </div>
                  <!--end::Col-->
                  <!--begin::Col-->
                  <div class="col-md-6">
                    <div class="row mb-3">
                      <label for="inputEmail3" class="col-sm-3 col-form-label">Tgl Nota:</label>
                      <div class="col-sm-9">
                        <input type="email" class="form-control" id="inputEmail3" placeholder="3012-12-12" />
                      </div>
                    </div>
                  </div>
                  <!--end::Col-->

                  <!--begin::Col-->
                  <div class="col-md-9">
                    <div class="row mb-3">
                      <label for="validationCustom04" class="col-sm-2 form-label">Kode: </label>
                      <div class="col-sm-10">
                        <select class="form-select " id="validationCustom04" required>
                          <option selected disabled value=""></option>
                          <option>001 | kodi</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <!--end::Col-->
                </div>
                <!--end::Row-->
              </div>
              <!--end::Body-->
            </form>
            <!--end::Form-->
          </div>

          <!--begin::Form Validation-->
          <div class="card card-info card-outline mb-4">
            <!--begin::Form-->
            <form class="needs-validation" novalidate>
              <!--begin::Body-->
              <div class="card-body">
                <!--begin::Row-->
                <div class="row g-3">
                  <!--begin::Col-->
                  <div class="col-md-4">
                    <label for="validationCustom01" class="form-label"><b>Nama Barang</b></label>
                    <input
                      type="text"
                      class="form-control"
                      id="validationCustom01"
                      value=""
                      required />
                    <div class="valid-feedback">Looks good!</div>
                  </div>
                  <!--end::Col-->
                  <!--begin::Col-->
                  <div class="col-md-2">
                    <label for="validationCustom02" class="form-label"><b>Id Barang</b></label>
                    <input
                      type="text"
                      class="form-control"
                      id="validationCustom02"
                      required />
                    <div class="valid-feedback">Looks good!</div>
                  </div>
                  <!--end::Col-->
                  <div class="col-md-2">
                    <label for="validationCustom02" class="form-label"><b>Harga Satuan</b></label>
                    <input
                      type="text"
                      class="form-control"
                      id="validationCustom02"
                      required />
                    <div class="valid-feedback">Looks good!</div>
                  </div>
                  <!--end::Col-->
                  <div class="col-md-2">
                    <label for="validationCustom02" class="form-label"><b>Jumlah Beli</b></label>
                    <input
                      type="text"
                      class="form-control"
                      id="validationCustom02"
                      placeholder="Masukan Jumlah"
                      required />
                    <div class="valid-feedback">Looks good!</div>
                  </div>
                  <!--end::Col-->
                  <div class="col-md-2">
                    <label for="validationCustom02" class="form-label"><b>Harga Akhir</b></label>
                    <input
                      type="text"
                      class="form-control"
                      id="validationCustom02"
                      required />
                    <div class="valid-feedback">Looks good!</div>
                  </div>
                  <!--end::Col-->
                </div>
                <!--end::Row-->
              </div>
              <!--end::Body-->
              <!--begin::Footer-->
              <div class="card-footer">
                <button type="submit" class="col-sm-12 btn btn-primary">Submit</button>
              </div>
              <!--end::Footer-->
            </form>
            <!--end::Form-->
          </div>
          <!--end::Form Validation-->

          <div class="card card-success card-outline mb-4">
            <!--begin::Header-->
            <div class="card-header">
              <div class="card-title">Daftar Barang</div>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body">

              <table class="table table-bordered">
                <tr>
                  <th>No</th>
                  <th>Nama Barang</th>
                  <th>Harga Satuan</th>
                  <th>Jumlah</th>
                  <th>Harga Akhir</th>
                  <th>Opsi</th>
                </tr>
              </table>
            </div>
            <hr>
            <!--end::Body-->

              <!--begin::Body-->
              <div class="card-body">
                <!--begin::Row-->
                <div class="row g-3">
                  <!--begin::Col-->
                  <div class="col-md-6">
                    <div class="row mb-3">
                      <label for="inputEmail3" class="col-sm-3 col-form-label">Supplier:</label>
                      <div class="col-sm-9">
                        <input type="int" class="form-control" id="inputEmail3" />
                      </div>
                    </div>
                  </div>
                  <!--end::Col-->
                  <!--begin::Col-->
                  <div class="col-md-6">
                    <div class="row mb-3">
                      <label for="inputEmail3" class="col-sm-3 col-form-label">Keterangan</label>
                      <div class="col-sm-9">
                        <input type="email" class="form-control" id="inputEmail3" />
                      </div>
                    </div>
                  </div>
                  <!--end::Col-->

          </div>

          <div class="card-footer">
            <button type="submit" class="col-sm-6 btn btn-danger">Simpan</button>
          </div>
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>
<!--end::App Main-->


<?php
include('./template/footer.php')
?>