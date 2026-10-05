<!DOCTYPE html>
<html>
<head>
    <title>BCA Information</title>
</head>

<body>

<h2>BCA Information</h2>

<button onclick="loadContent()">Display BCA Content</button>

<br><br>

<div id="content"></div>

<script>

function loadContent()
{
    var xhr = new XMLHttpRequest();

    xhr.open("GET", "BCA.txt", true);

    xhr.onload = function()
    {
        if (xhr.status == 200)
        {
            document.getElementById("content").innerHTML =
                xhr.responseText.replace(/\n/g, "<br>");
        }
        else
        {
            document.getElementById("content").innerHTML =
                "Unable to load file.";
        }
    };

    xhr.send();
}

</script>

</body>
</html>

