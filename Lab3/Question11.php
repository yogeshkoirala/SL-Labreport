<!DOCTYPE html>
<html>
<head>
    <title>Display BCA Content</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body { font-family: Arial; }
        #content {
            width: 400px;
            padding: 10px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<h2>BCA Description</h2>

<button id="load">Load BCA Content</button>

<div id="content"></div>

<script>
$(document).ready(function() {

    $("#load").click(function() {
        $.ajax({
            url: "BCA.txt",
            success: function(data) {
                $("#content").text(data);
            }
        });
    });

});
</script>

</body>
</html>