<?php
$servername = "sql202.infinityfree.com";
$username = "if0_41795768";
$password = "DarxCuzH2N6RgBs";
$dbname = "if0_41795768_johnnyportfolio_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // This part replaces lines 14-17 in your screenshot for better security
    $stmt = $conn->prepare("INSERT INTO inquiries (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Transmission Successful</title>
            <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    background: #050505;
                    color: #ffffff;
                    font-family: 'Space Grotesk', sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    overflow: hidden;
                    /* Single high-res background */
                    background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), 
                                url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=2070');
                    background-size: cover;
                    background-position: center;
                }
                .success-container {
                    width: 100%;
                    max-width: 600px; /* Limits it to one central box */
                    padding: 20px;
                }
                .success-box {
                    border: 2px solid #00f2ff;
                    padding: 3rem;
                    text-align: center;
                    background: rgba(0, 242, 255, 0.05);
                    backdrop-filter: blur(15px);
                    box-shadow: 0 0 40px rgba(0, 242, 255, 0.2);
                }
                h1 {
                    font-size: clamp(2rem, 5vw, 3.5rem);
                    color: #00f2ff;
                    text-transform: uppercase;
                    letter-spacing: 8px;
                    margin-bottom: 15px;
                }
                p {
                    font-size: 1.1rem;
                    color: #cccccc;
                    margin-bottom: 35px;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                }
                .btn {
                    display: inline-block;
                    padding: 15px 40px;
                    border: 1px solid #00f2ff;
                    color: #00f2ff;
                    text-decoration: none;
                    font-weight: bold;
                    letter-spacing: 3px;
                    transition: 0.4s ease;
                    text-transform: uppercase;
                }
                .btn:hover {
                    background: #00f2ff;
                    color: #000;
                    box-shadow: 0 0 20px #00f2ff;
                }
            </style>
        </head>
        <body>
            <div class="success-container">
                <div class="success-box">
                    <h1>SUCCESS</h1>
                    <p>DATA RECEIVED. I WILL GET BACK TO YOU SHORTLY.</p>
                    <a href="index.html" class="btn">RETURN TO TERMINAL</a>
                </div>
            </div>
 </body>
        </html>
        <?php
    } else {
        echo "CRITICAL_SYSTEM_ERROR: " . $conn->error;
    }
    $stmt->close(); 
}
$conn->close(); 
?>