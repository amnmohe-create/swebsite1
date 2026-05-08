<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMINE STORE</title>
    <link rel="stylesheet" href="style.css">
    <style>
        td img { 
            width: 200px;
            height: 200px;
            object-fit: cover;
        } 
    </style>
    <script>
        function afficherPrix(prix) {
            alert("PRIX IS : " + prix + " DA");
        }
    </script>
</head>
<body>
    <table border="1" width="100%">
        <tr>
            <th colspan="5" class="head">
                <h1>AMINE STORE</h1>
                <a href="login.html" class="login-btn">LOGIN</a>
            </th>
        </tr>
        <tr>
            <td colspan="5" class="category-homme"> WATCHES</td>
        </tr>
        <tr>
            <td onclick="afficherPrix(220)"><a href="order_watch1.html"><img src="project_website/pic1.jpg"></a></td>
            <td onclick="afficherPrix(266)"><a href="order_watch2.html"><img src="project_website/pic2.jpg"></a></td>
            <td onclick="afficherPrix(588)"><a href="order_watch3.html"><img src="project_website/pic3.jpg"></a></td>
            <td onclick="afficherPrix(1239)"><a href="order_watch4.html"><img src="project_website/pic4.jpg"></a></td>
            <td onclick="afficherPrix(122)"><a href="order_watch5.html"><img src="project_website/pic5.jpg"></a></td>
        </tr>
        <tr>
            <td class="prix-homme">220 DA</td>
            <td class="prix-homme">266 DA</td>
            <td class="prix-homme">588 DA</td>
            <td class="prix-homme">1239 DA</td>
            <td class="prix-homme">122 DA</td>
        </tr>
        <tr>
            <td colspan="5" class="category-femme"> PHONES</td>
        </tr>
        <tr>
            <td onclick="afficherPrix(12000)"><a href="order_phone1.html"><img src="project_website/phone1.jpg"></a></td>
            <td onclick="afficherPrix(13000)"><a href="order_phone2.html"><img src="project_website/phone2.jpg"></a></td>
            <td onclick="afficherPrix(14000)"><a href="order_phone3.html"><img src="project_website/phone3.jpg"></a></td>
            <td onclick="afficherPrix(19000)"><a href="order_phone4.html"><img src="project_website/phone4.jpg"></a></td>
            <td onclick="afficherPrix(9000)"><a href="order_phone5.html"><img src="project_website/phone5.jpg"></a></td>
        </tr>
        <tr>
            <td class="prix-homme">12000 DA</td>
            <td class="prix-homme">13000 DA</td>
            <td class="prix-homme">14000 DA</td>
            <td class="prix-homme">19000 DA</td>
            <td class="prix-homme">9000 DA</td>
        </tr>
        <tr>
            <td colspan="5" class="category-homme"> SHOES</td>
        </tr>
        <tr>
            <td onclick="afficherPrix(100)"><a href="order_shoas1.html"><img src="project_website/shoas1.jpg"></a></td>
            <td onclick="afficherPrix(150)"><a href="order_shoas2.html"><img src="project_website/shoas2.jpg"></a></td>
            <td onclick="afficherPrix(200)"><a href="order_shoas3.html"><img src="project_website/shoas3.jpg"></a></td>
            <td onclick="afficherPrix(800)"><a href="order_shoas4.html"><img src="project_website/shoas4.jpg"></a></td>
            <td onclick="afficherPrix(599)"><a href="order_shoas5.html"><img src="project_website/shoas5.jpg"></a></td>
        </tr>
        <tr>
            <td class="prix-homme">100 DA</td>
            <td class="prix-homme">150 DA</td>
            <td class="prix-homme">200 DA</td>
            <td class="prix-homme">800 DA</td>
            <td class="prix-homme">599 DA</td>
        </tr>
        <tr>
            <td colspan="5" class="category-femme"> JACKETS</td>
        </tr>
        <tr>
            <td onclick="afficherPrix(100)"><a href="order_jacket1.html"><img src="project_website/jacket1.jpg"></a></td>
            <td onclick="afficherPrix(150)"><a href="order_jacket2.html"><img src="project_website/jacket2.jpg"></a></td>
            <td onclick="afficherPrix(200)"><a href="order_jacket3.html"><img src="project_website/jacket3.jpg"></a></td>
            <td onclick="afficherPrix(800)"><a href="order_jacket4.html"><img src="project_website/jacket4.jpg"></a></td>
            <td onclick="afficherPrix(599)"><a href="order_jacket5.html"><img src="project_website/jacket5.jpg"></a></td>
        </tr>
        <tr>
            <td class="prix-homme">100 DA</td>
            <td class="prix-homme">150 DA</td>
            <td class="prix-homme">200 DA</td>
            <td class="prix-homme">800 DA</td>
            <td class="prix-homme">599 DA</td>
        </tr>
    </table>
</body>
</html>