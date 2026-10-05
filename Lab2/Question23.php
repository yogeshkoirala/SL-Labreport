<?php

$info = [

    'name' => 'Ram Bahadur',

    'address' => 'Lalitpur',

    'email' => 'info@ram.com',

    'phone' => 98454545,

    'website' => 'www.ram.com'

];

?>

<h3> Personal Information Using Associative Array</h3>

<table border="1" cellpadding="8">

    <tr>

        <th>Information</th>

        <th>Details</th>

    </tr>

    <?php

    foreach ($info as $key => $value) {

        echo "<tr>";

        echo "<td>" . ucfirst($key) . "</td>";

        echo "<td>$value</td>";

        echo "</tr>";

    }

    ?>

</table>
