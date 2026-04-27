<table style= "border-collapse;" border="1">

<tr>
    <td>Nip</td>
    <td>Nama</td>
    <td>alamat</td>
    <td>kota</td>
    <td>jenis kelamin</td>
</tr>

<?php 
$biodata = array(
    ['Nip' => '123456789', 'Nama' => 'Rizky', 'Alamat' => 'Jl. Merdeka No. 1', 'Kota' => 'Jakarta', 'Jenis Kelamin' => 'L'],
    ['Nip' => '987654321', 'Nama' => 'Agung', 'Alamat' => 'Jl. Sudirman No. 2', 'Kota' => 'Bandung', 'Jenis Kelamin' => 'L'],
    ['Nip' => '456789123', 'Nama' => 'Budi', 'Alamat' => 'Jl. Gatot Subroto No. 3', 'Kota' => 'Surabaya', 'Jenis Kelamin' => 'L']
);

    foreach ($biodata as $data) {
        echo "<tr>";
        echo "<td>" . $data['Nip'] . "</td>";
        echo "<td>" . $data['Nama'] . "</td>";
        echo "<td>" . $data['Alamat'] . "</td>";
        echo "<td>" . $data['Kota'] . "</td>";
        echo "<td>" . $data['Jenis Kelamin'] . "</td>";
        echo "</tr>";
    }
?>


</table>