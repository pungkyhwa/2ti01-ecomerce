<?php
    include "function.php";
    $id = $_GET['id'];
    global $conn;
    // row data dari sql
    $queri = "select * from bank where id_bank = $id";
    $data = tampil($queri);
    foreach ($data as $row) {

?>
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Edit Data BANK</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php?page=home">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit BANK</li>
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
                    <div class="card-title">Edit tambah data bank</div>
                  </div>
                  <form method="post" action="" name="tambah_bank">
                    <div class="card-body">
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Nama Bank</label>
                        <input
                          type="text"
                          name = "nm_bank"
                          class="form-control"
                          id="exampleInputEmail1"
                          value="<?php echo $row['nm_bank'] ?>"
                        />
                      
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Singkatan Bank</label>
                        <input
                          type="text"
                          name = "nm_bank_singkatan"
                          class="form-control"
                          id="exampleInputEmail1"
                          value="<?php echo $row['singkatan_bank'] ?>"
                        />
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
  $input_nm_bank = $_POST['nm_bank']; 
  $input_nm_bank_singkatan = $_POST['nm_bank_singkatan']; 

  $query = mysqli_query($conn,"UPDATE bank SET nm_bank='$input_nm_bank',singkatan_bank='$input_nm_bank_singkatan' WHERE id_bank='$id'");

  echo "<script type='text/javascript'>alert('berhasil di input ');  window.location.href = 'index.php?page=halaman/bank/tampil'; </script>";
  
}
?>