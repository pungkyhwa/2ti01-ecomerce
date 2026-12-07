<?php
    include "function.php";
    $id = $_GET['id'];
    global $conn;
    // row data dari sql
    $queri = "select * from model_barang where id_model = $id";
    $data = tampil($queri);
    foreach ($data as $row) {

?>
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Edit Data model</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php?page=home">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit model</li>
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
                    <div class="card-title">Edit tambah data model</div>
                  </div>
                  <form method="post" action="" name="tambah_bank">
                    <div class="card-body">
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Nama model</label>
                        <input
                          type="text"
                          name = "nm_model"
                          class="form-control"
                          id="exampleInputEmail1"
                          value="<?php echo $row['nm_model'] ?>"
                        />
                      
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">keterangan</label>
                        <textarea name="keterangan" class="form-control" id=""><?php echo $row['keterangan'] ?></textarea>
                        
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
<?php 
}
if(isset($_POST['submit'])){
  $nm_model = $_POST['nm_model']; 
  $keterangan = $_POST['keterangan']; 

  $query = mysqli_query($conn,"UPDATE model_barang SET nm_model='$nm_model',keterangan='$keterangan' WHERE id_model='$id'");

  echo "<script type='text/javascript'>alert('berhasil di input ');  window.location.href = 'index.php?page=halaman/model/tampil'; </script>";
  
}
?>