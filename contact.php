<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "tonemail@gmail.com";
    $subject = "Nouveau message de PWD";
    $body = "Nom: $name\nEmail: $email\nMessage: $message";
    $headers = "From: $email" . "\r\n";

    if(mail($to, $subject, $body, $headers)){
        echo "<script>alert('Merci ! Votre message a été envoyé.');window.location='contact.html';</script>";
    } else {
        echo "<script>alert('Erreur. Veuillez réessayer.');window.location='contact.html';</script>";
    }
}
?>

        <style>
            body { font-family: Arial, sans-serif; text-align: center; padding: 100px; background: #f0f4f8; }
            h2 { color: #0D3B66; }
            p { font-size: 1.2em; margin: 10px 0; }
            a { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #FF6B35; color: #fff; text-decoration: none; border-radius: 8px; transition: 0.3s; }
            a:hover { background-color: #e65c2b; }
            /* Contact Hero */
.contact-hero {
    text-align: center;
    padding: 100px 20px;
    background: linear-gradient(135deg, #0D3B66, #00FFAA);
    color: #FFFFFF;
}

.contact-hero h1 {
    font-size: 2.8em;
    margin-bottom: 20px;
}

.contact-hero p {
    font-size: 1.2em;
}

/* Formulaire de contact */
.contact-form {
    padding: 50px 20px;
    display: flex;
    justify-content: center;
}

.contact-form form {
    max-width: 500px;
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact-form input, 
.contact-form textarea {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 1em;
    width: 100%;
}

.contact-form textarea {
    resize: vertical;
    min-height: 120px;
}

.contact-form button {
    padding: 15px;
    border: none;
    border-radius: 8px;
    background-color: #FF6B35;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s;
}

.contact-form button:hover {
    background-color: #e65c2b;
}

/* Responsive Contact */
@media (max-width: 768px) {
    .contact-form {
        padding: 30px 20px;
    }
}

        </style>
    </head>
    <body>
        <h2>Formulaire reçu !</h2>
        <p><strong>Nom :</strong> $name</p>
        <p><strong>Email :</strong> $email</p>
        <p><strong>Message :</strong> $message</p>
        <a href='contact.html'>Retour à la page Contact</a>
    </body>
    </html>";
}
?>
sty