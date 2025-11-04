<html>

<head>
    <script>
        function showUser(str) {
            if (str == "") {
                document.getElementById("my-table").innerHTML = "";
                return;
            } else {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("my-table").innerHTML = this.responseText;
                    }
                };
                xmlhttp.open("POST", "family.php?id=" + str, true);
                xmlhttp.send();
            }
        }
    </script>
</head>

<body>

    <form>
        <select name="users" onchange="showUser(this.value)">
            <option value="">Select a person:</option>
            <option value="5">Musab</option>
            <option value="6">Nawas</option>
            <option value="7">M Musab</option>
            <option value="8">Glenn Quagmire</option>
        </select>
    </form>
    <br>
    <div id="my-table"><b>Person info will be listed here...</b></div>

</body>

</html>