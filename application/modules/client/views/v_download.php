<?php
 
 header("Content-type: application/vnd-ms-excel");
 
 header("Content-Disposition: attachment; filename=$title.xls");
 
 header("Pragma: no-cache");
 
 header("Expires: 0");
 
 ?>
 
 <table border="1" width="100%">
      <thead> 
           <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>ISBN</th>
			</tr>
      </thead>
      <tbody>
           <?php //$i=1; foreach($buku as $buku) { ?>
 
           <tr>
 
                <td>Tulisan 1<?php //echo $buku->judul; ?></td>
                <td>Tulisan 2<?php //echo $buku->penulis; ?></td>
                <td>Tulisan 3<?php //echo $buku->isbn; ?></td>
 
           </tr>
 
           <?php //$i++; } ?>
 
      </tbody>
 
 </table>