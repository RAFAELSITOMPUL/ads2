<div class="card">
        <h2 style="font-size:16px;margin:0 0 10px">History Lapor Sampah</h2>
        <div class="grid">
          <?php
        $sampah = mysqli_query($koneksi,"SELECT tb_lapor_sampah.*, tb_user.username FROM tb_lapor_sampah INNER JOIN tb_user ON tb_lapor_sampah.id_user=tb_user.id_user ORDER BY waktu DESC");
        WHILE($dtsampah = mysqli_fetch_array($sampah)){
        ?>
          <div class="item">
            <div class="thumb"><img src="uploads/<?= $dtsampah['foto']; ?>" width="50" height="50"></div>
            <div>
              <h3><?= $dtsampah['username']; ?></h3>
              <p><?= $dtsampah['keterangan']; ?></p>
            </div>
          </div>
        <?php
        }
        ?> 
        </div>
      </div>