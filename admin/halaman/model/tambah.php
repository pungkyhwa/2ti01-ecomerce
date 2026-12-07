<?php
include "function.php"; 
if(isset($_POST['submit'])){
  global $conn;
  $input_nm_model = $_POST['nm_model']; 
  $input_keterangan = $_POST['keterangan']; 

  $query = mysqli_query($conn,"INSERT INTO model_barang (nm_model, keterangan) VALUES ('$input_nm_model','$input_keterangan')");

  echo "<script type='text/javascript'>alert('berhasil di input ');  window.location.href = 'media.php?page=halaman/model/tampil'; </script>";
}

?>
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Tambah Data BANK</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="media.php?page=home">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah BANK</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="row g-4">
              
              <!-- Quick Example -->
              <div class="col-md-6">
                <div class="card card-primary card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">Form tambah data Model</div>
                  </div>
                  <form method="post" action="" name="tambah_bank">
                    <div class="card-body">
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Nama Model</label>
                        <input
                          type="text"
                          name = "nm_model"
                          class="form-control"
                          id="exampleInputEmail1"
                          aria-describedby="emailHelp"
                        />
                      
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="" rows="10" class="form-control"></textarea>
                       
                      </div>
                      
                    <div class="card-footer">
                      <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>
     