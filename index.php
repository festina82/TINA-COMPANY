<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TINA  COMPANY</title>
    <link rel="stylesheet" href="tina.css">
    <link rel="stylesheet" href="tina.js">
</head>
<body>
<button id="scrollToTop">^ Top</button>
    <header>
    <nav>
            <h1>TINA IT SERVICES COMPANY</h1> 
            
                <ul>
                    <li><a href="#home" onclick="showSection('home')">Home</a></li>
                    <li><a href="#about" onclick="showSection('about')">About Us</a></li>
                    <li><a href="#projects" onclick="showSection('projects')">Projects</a></li>
                    <li><a href="#contact" onclick="showSection('contact')">Contact</a></li>
                </ul>
            </nav>
        </header>
    
    <main>
        <section id="home">
            <h2 >TINA IT SERVICES: Your Trusted Partner for IT Solutions</h2>
            <h style="color: blue;font: size 20px;"> Empowering Businesses with Innovative IT Services</h> <br>
            <img src="IMAGES/teamA.jpg" alt="our tasks"> <img src="IMAGES/teampc2.jpg"><img src="IMAGES/teamB.jpg"> 
            <img src="IMAGES/teampc1.jpg"><br>
            <p>TINA IT SERVICES is a leading provider of comprehensive IT solutions, dedicated to helping businesses thrive in today's digital landscape.
                 We offer a wide range of services, from managed IT support to cloud solutions and cybersecurity, tailored to meet the specific needs of each client. 
                 Our team of experienced professionals is committed to delivering reliable, scalable, and cost-effective IT solutions that drive business growth.</p> <br>
            <h style="background-color: yellow;">KEY SERVICES</h><br>
            <ol>
                <li>Managed IT Services: Proactive IT support, 24/7 monitoring, and help desk services.</li>
                <li>Cloud Solutions: Cloud migration, management, and optimization.</li>
                <li>Cybersecurity: Comprehensive cybersecurity solutions.</li>
                <li>IT Consulting: Expert guidance and strategic planning.</li>
                <li>Network Solutions: Design, implementation, and management of network infrastructure.</li>
            </ol>
        </section>

        <section id="about">
            <h2 style="text-decoration: solid;" >About TINA IT SERVICES COMPANY</h2>
            <p style="background-color: burlywood; color:black">At TINA IT SERVICES, we believe technology should empower businesses, not complicate them.  We understand the challenges organizations face in today's ever-evolving digital landscape, and we're passionate about providing tailored IT solutions that drive growth and efficiency.

</p><br>
<img src="IMAGES/SERVICES.jpg"> <img src="IMAGES/TINAS COMPANY.jpg"> <img src="IMAGES/PROJECT.jpg">
<p style="background-color: burlywood; color:black">TINA IT SERVICES was founded in 2020, by Dr Festina Wambura, who recognized a critical need for accessible and reliable IT support for businesses of all sizes.  Too often, companies struggle to keep pace with technological advancements, leading to lost productivity, security vulnerabilities, and missed opportunities.  We set out to change that.

</p><br>
<p style="background-color: burlywood; color:black">Our mission is simple: to be your trusted IT partner, providing expert guidance and comprehensive solutions that help you achieve your business goals. We're not just a service provider; we're an extension of your team, dedicated to understanding your unique needs and delivering customized solutions that fit your budget and objectives.

</p><br>
<img src="IMAGES/MISSION1.png"> <img src="IMAGES/MISSION.jpg">
            <div class="about-me-content"> 
                 
                <p style="background-color: burlywood; color:black">We are highly motivated and results-oriented in Software Engineering and Web Developing. with a passion for creating innovative and user-friendly solutions. I have 3 years of experience in software engineering and possess a strong understanding of programming languages. We are quick learner and a strong team player with excellent communication and problem-solving skills. I am always eager to learn new technologies and stay updated with the latest industry trends.</p>
        
            </div>
        </section>


        <section id="projects">
            <h2>Our Projects</h2>
            <div class="project">
                <h3>Project 1</h3>
                <p>This cybersecurity project involves building a basic Intrusion Detection System (IDS). The IDS will:<br>

                    1.Monitor network traffic: Analyze data passing through a network.<br>
                    2.Detect threats:Identify known attacks (like malware) and unusual activity.<br>
                    3.Generate alerts:Warn about potential security breaches.<br>
                    
                    This project helps learners understand cybersecurity concepts, network analysis, and basic machine learning.<br>
                    </p>
                <img src="IMAGES/IMAGE3.jpg" alt="Project 1 Image">
            </div>
            <div class="project">
                <h3>Project 2</h3>
                <p>This IT Consulting project focuses on automating a specific business process. <br>

                    
                    1.Analyze: Identify a process in a company (or a simulated one).<br>
                    2.Plan: Determine the needs and find the right technology (like RPA).<br>
                    3.Design: Create a plan for how the automation will work.<br>
                    4.Implement: Build a prototype or simulation.<br>
                    5.Evaluate: See how well the automation works and if it improves things like time and cost.
 <br>                   
                    This project helps learners understand how to analyze business needs, propose IT solutions, and evaluate their effectiveness.
                    </p><br>
                <img src="IMAGES/PROJECT.jpg" alt="Project 2 Image">
            </div>
        </section>

        <?php

// Database connection (replace with your actual credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO contact (name, email, message) VALUES (:name, :email, :message)");

    // Bind parameters to the prepared statement
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':message', $message);

    try {
        // Execute the statement
        $stmt->execute();
        echo "<p>Message sent successfully!</p>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $stmt->close();
}

$conn = null; // Close the database connection
?>


        <section id="contact">
            <h2>Contact Us</h2>
            <p>You can easily reach us at the following contacts:</p>
        <p><strong>Vodacom:</strong> +255 749911398</p>
        <p><strong>Yas:</strong> +255 775 911 398</p>
        <p><strong>Airtel:</strong> +255 6123 345 666</p>
        <p><strong>Email:</strong> juliusfestina@gmail.com</p>
            <form>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required placeholder="enter your name"><br><br>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="enter your email"><br><br>

                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required placeholder="Any message"></textarea><br><br>

                <button type="submit" style="background-color: blue;">Submit</button>


            </form>
        </section>
    </main>
        <footer>
            <p>©2025  Tina Company. All Rights Reserved</p>
        </footer>
     <script src="tina.js"></script>   
</body>
</html>