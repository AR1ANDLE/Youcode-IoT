<? 

$conn = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');

?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li>
                    <a href="">Home</a>
                    <a href="">Dashboard informations</a>
                    <a href="">Manage Connections</a>
                </li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="">
            <article>
                <h2>Total Devices</h2>
                <p><? echo 'to get from php'?></p>
            </article>
            <article>
                <h2>Active Devices</h2>
                <p><?echo 'to get'?></p>
            </article>
            <article>
                <h2>Offline Devices</h2>
                <p><?echo 'to get'?></p>
            </article>
        </section>

    </main>
</body>
</html>