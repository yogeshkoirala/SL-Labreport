<?php

$cities = [
    "Nepal" => ["Kathmandu", "Pokhara", "Biratnagar", "Dharan", "Butwal"],
    "India" => ["Delhi", "Mumbai", "Kolkata", "Chennai", "Bangalore"],
    "USA" => ["New York", "Los Angeles", "Chicago", "Houston", "Boston"],
    "Japan" => ["Tokyo", "Osaka", "Kyoto", "Nagoya", "Hiroshima"]
];

/* AJAX Request */
if (isset($_GET["country"])) {

    $country = $_GET["country"];

    if (isset($cities[$country])) {
        foreach ($cities[$country] as $city) {
            echo "<option value='$city'>$city</option>";
        }
    }

    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Country City Dropdown</title>
</head>

<body>

<h2>Country and City Selection</h2>

<label>Select Country:</label>

<select id="country" onchange="loadCities()">
    <option value="">Select Country</option>
    <option value="Nepal">Nepal</option>
    <option value="India">India</option>
    <option value="USA">USA</option>
    <option value="Japan">Japan</option>
</select>

<br><br>

<label>Select City:</label>

<select id="city">
    <option value="">Select City</option>
</select>

<script>

function loadCities() {

    var country = document.getElementById("country").value;
    var city = document.getElementById("city");

    city.innerHTML = "<option value=''>Loading...</option>";

    if (country == "") {
        city.innerHTML = "<option value=''>Select City</option>";
        return;
    }

    var xhr = new XMLHttpRequest();

    xhr.open("GET", window.location.pathname + "?country=" + encodeURIComponent(country), true);

    xhr.onload = function() {

        if (xhr.status == 200) {
            city.innerHTML = "<option value=''>Select City</option>";
            city.innerHTML += xhr.responseText;
        } else {
            city.innerHTML = "<option value=''>Error loading cities</option>";
        }
    };

    xhr.onerror = function() {
        city.innerHTML = "<option value=''>AJAX Error</option>";
    };

    xhr.send();
}

</script>

</body>
</html>