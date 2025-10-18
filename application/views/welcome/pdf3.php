<link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!--Import materialize.css-->
<link href="<?php echo site_url(); ?>assets/admin/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
<!--Let browser know website is optimized for mobile-->
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
 
<div class="box-body mdl-cell--12-col">
 
    <h3 class="mdl-cell mdl-cell--12-col">Data Siswa SMK Taruna Bhakti </h3>
   
    <div class="container">
         
            <table class="table table-bordered" >
                <thead>
                    <tr>
                      <th class="short">#</th>
                      <th class="normal">First Name</th>
                      <th class="normal">Last Name</th>
                      <th class="normal">Username</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no=1; ?>
                    <?php foreach($users as $user): ?>
                      <tr>
                      <td><?php echo $no; ?></td>
                      <td><?php echo $user['firstname']; ?></td>
                      <td><?php echo $user['lastname']; ?></td>
                      <td><?php echo $user['email']; ?></td>
                      </tr>
                    <?php $no++; ?>
                    <?php endforeach; ?>
                  </tbody>
            </table>
        </div>
</div>  
 
<div class="box-footer clearfix">
    <?php //echo $jum_penguji;  ?>
</div>
</div>    
 
<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="<?php echo site_url(); ?>assets/admin/assets/js/bootstrap.min.js" type="text/javascript"></script>
</body>