<?php
//variabel
$nama = "Rizky";

//array 
$nm_mhs = array("Agung", "Rudi", "Abdul","Budi","Deni");
$kota = ["Jakarta", "Bandung", "Surabaya","Bogor","Depok"];

echo "$nm_mhs[3]<br>";

$nm_mhs[3] = "Bondan";
echo "$nm_mhs[3]<br>";

echo "$kota[0]<br>";
echo "$kota[1]<br>";
echo "$kota[2]<br>";
echo "$kota[3]<br>";
echo "$kota[4]<br>";

echo "=======================================<br>";

for ($i=0; $i < 5 ; $i++) {
    echo"$kota[$i]<br>";
}

print_r($nm_mhs);

foreach ($kota as $dataKt) {
    echo "$dataKt<br>";
}

echo "=======================================<br>";

//asosiatif array
$bio = array('NIM' => '123456789', 'Nama' => 'Rizky', 'Jurusan' => 'Teknik Informatika');

echo "$bio[Nama]<br>";
echo "$bio[NIM]<br>";
echo "$bio[Jurusan]<br>";

foreach ($bio as $baris => $value) {
    echo "$baris : $value<br>";
}

//multidimensi array
$biodata = array(
    ['NIM' => '123456789', 'Nama' => 'Rizky', 'Jurusan' => 'Teknik Informatika'],
    ['NIM' => '987654321', 'Nama' => 'Agung', 'Jurusan' => 'Sistem Informasi'],
    ['NIM' => '456789123', 'Nama' => 'Budi', 'Jurusan' => 'Teknik Komputer']
);

echo "Nama :" . $biodata[0]['Nama'] . "<br>";
echo "NIM :" . $biodata[1]['NIM'] . "<br>";
echo "Jurusan :" . $biodata[2]['Jurusan'] . "<br>";

echo "=======================================<br>";

foreach ($biodata as $data) {
    echo "Nama : " . $data['Nama'] . "<br>";
    echo "NIM : " . $data['NIM'] . "<br>";
    echo "Jurusan : " . $data['Jurusan'] . "<br>";
}


?>

<table>
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
    </tr>

    <tr>
        <td> .$echo $data['NIM'].</td>
        <td> .$echo $data['Nama']. </td>
        <td> .$echo $data['Jurusan']. </td>
    </tr>
</table>