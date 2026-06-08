<div id="page-wrapper">
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                       Data Menu
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">


<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style type="text/css">
<!--
a{color:#000000;}
a:visited{color:#FFFF00;}
a:active{color:#FFFF00; text-decoration:none;}
.style1 {font-size: 24px;font-weight: bold;}
.style3 {font-size: 15px}
.scroll{width:auto; overflow:scroll; height:600px;}
.style4 {font-size: 18px}
button {text-decoration:none; border:none; background-color:#CCCCCC; clear:both; width:100%; height:max; cursor:pointer;}
</style>
<script src="../ajax.js"></script>
<script src="ajax.js"></script>
</head>
<body>
<h2><strong>
<div style="background-color:white; height:40px;">
  <p align="center">Data Semua Menu</p> 
</div>
</strong></h2>
<table  width="100%" height="522" border="1" align="center" cellpadding="0" cellspacing="0" bordercolor="#00CCFF" bgcolor="#CCCCCC">
<tr>

<td width="80%" height="520" valign="top">
<div class="scroll" id="tampil">
<!-- Table Show Menu -->
<table width="100%" border="1" bordercolor="#00CCFF" cellpadding="0" cellspacing="0" align="left" bgcolor="#FFFFFF">
  <tr class="style3" bgcolor="#999999">
    <td align="center" valign="middle"><strong>
      <button onClick="urutnama()" value="Nama Item"><span class="style4">Nama Item</span></button>
    </strong></td>
    <td  align="center" valign="middle"><strong>
      <button onClick="urutjenis()" value="Jenis"><span class="style4">Jenis</span></button>
    </strong></td>
    <td  height="38" align="center" valign="middle"><strong>
      <button onClick="urutHarga()" value="harga"><span class="style4">Harga</span></button>
    </strong></td>
    <td  height="38" align="center" valign="middle"><strong>
      <button onClick="urutstatus()" value="status"><span class="style4">Status</span></button>
    </strong></td>
    <td  align="center" valign="middle"><strong>
      <button value="option"><span class="style4">Option</span></button>
    </strong></td>
  </tr>
  <tr>
  <?php 
			include "koneksi.php";
			$hitung=1;
			$query_ambil=mysql_query("select * from tb_item order by nama_item asc") or die(mysql_error());
			while($value=mysql_fetch_array($query_ambil)){
				
			?>
  <!-- Melakukan Perulangan -->
  <tr <?php 
				if($hitung % 2==0){
				echo "bgcolor=#FFFFFF";
				}else{
				echo "bgcolor=#CCCCCC";
				}
				?>>
    <td height="40" align="left" p><?php echo $value['2']; ?></font></td>
    <td p align="left"><?php echo $value['3'] ?></td>
    <td p align="center"><?php echo $value['5'] ?></td>
    <td p align="center"><?php $status=$value['7'];
					if($status=="1"){
					echo "<font color=blue><b>Menu Aktif</b></font>";
					echo "&nbsp;&nbsp;|| <a href=page/nonaktifkanmenu.php?id=".$value['0']."><font color=red>Nonaktifkan</font></a>"; 
					}else{
					echo "<font color=red><b>Menu Nonaktif</b></font>";
					echo "&nbsp;&nbsp;|| <a href=page/aktifkanmenu.php?id=".$value['0']."><font color=Blue>Aktifkan Menu</font></a>"; 
					}
					 ?>
        <font color="#FF0000"><B>?</B></font></td>
    <td p align="center"><a href="javascript:void()" onClick="editmenu(<?php echo $value['0'];?> )">Edit</a> || <a href="page/hapusmenu.php?id=<?php echo $value['0']?>" style="text-decoration:none; color:#000000" 
    	onClick="return confirm('<?php echo "Anda yakin akan menghapus ".$value['2']." dari menu?";?>')">Delete</a></td>
  </tr>
  <?php $hitung++;}?>
</table>




<!-- End Table Show Menu -->

</div>
</td><td width="20%" valign="top">




<!-- Form Insert Menu Baru -->
<form method="post" action="page/savemenu.php">
<table border="1" bordercolor="#00CCFF" cellpadding="0" cellspacing="0" align="right">
  <tr style="background:#666; color:#FF0;">
    <td height="64" colspan="2">
	<div align="center" class="style1">Tambah Menu </div></td>
  </tr>
  <tr>
    <td height="34">&nbsp;Nama Item </td>
    <td><input name="nama" type="text" class="style3" size="15" required="required" Placeholder="Isikan Nama Item"/></td>
  </tr>
  <tr>
    <td height="34">&nbsp;Kategori</td>
    <td><select class="style3" required="required" name="jenis">
		<option value="angkringan">Angkringan</option>
		<option value="gorengan">Gorengan</option>
		<option value="icecreamfloat">Ice Cream Float</option>
		<option value="indomie">Indomie</option>
		<option value="jus">Jus</option>
		<option value="kbh">KBH</option>
		<option value="kopihitam">Kopi Hitam</option>
		<option value="kopisusu">Kopi Susu</option>
		<option value="Lain-lain">Lain-Lain</option>
		<option value="milkshake">Milkshake</option>
		<option value="pancake">Pancake</option>
		<option value="pisangbakar">Pisang Bakar</option>
		<option value="rotibakar">Roti Bakar</option>
		<option value="sosis">Sosis</option>
		<option value="squash">Squash</option>
		<option value="teh">Teh</option>
		</select>
	</td>
  </tr>	
  <tr>
    <td height="53">Spesifikasi</td>
    <td>
	<input name="spesifikasi" type="radio" class="style3" size="15"required="required" value="makanan" checked="checked">
	Makanan
	<input name="spesifikasi" type="radio" class="style3" size="15"required="required" value="minuman">
	Minuman</td>
  </tr>
  <tr>
    <td height="38">&nbsp;Harga</td>
    <td><input name="harga" type="text" class="style3" size="15"required="required" onKeyPress="return angka(event)" placeholder="Isian Hanya Angka Bulat exp.:15000"></td>
  </tr>
  <tr>
    <td height="38" colspan="2" valign="middle">
	<input type="submit" class="style3" value="Simpan">
	<input type="reset" class="style3" value="Reset Data"></td>
  </tr>
</table>
<br>

</form>
<!-- End Form Insert Menu Baru -->

<br>
<br><br>
<br>

<div id="edit" class="style1"><!-- ini isi -->
<br>
<br>

</div>
</td></tr></table>
</body>
</html>
     <!-- /.table-responsive -->
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- /.col-lg-12 -->
        </div>
</div>
