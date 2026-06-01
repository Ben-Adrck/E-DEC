<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - E-DEC</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body{
            background:#f5f7fa;
        }

        .payment-card{
            max-width:600px;
            margin:auto;
            margin-top:50px;
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        .amount-box{
            background:#05084A;
            color:white;
            border-radius:15px;
            padding:25px;
            text-align:center;
        }

        .success-message{
            display:none;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="payment-card">

        <h2 class="text-center fw-bold mb-4">
            Paiement sécurisé E-DEC
        </h2>

        <div class="amount-box mb-4">
            <small>Montant à payer</small>
            <h1 class="fw-bold">5 100 FCFA</h1>
        </div>

        <form id="paymentForm">

            <div class="mb-3">
                <label class="form-label fw-bold">
                    Numéro Mobile Money
                </label>

                <input
                    type="tel"
                    id="phoneNumber"
                    class="form-control form-control-lg"
                    placeholder="06xxxxxxx"
                    oninput="verifyPhone()"
                    required
                >

                <div id="phoneMessage" class="mt-2"></div>
            </div>

            <div class="mb-4">

                <label class="form-label fw-bold">
                    Choisissez votre opérateur
                </label>

                <select class="form-select form-select-lg">
                    <option value="">Sélectionner</option>
                    <option>MTN Mobile Money</option>
                    <option>Airtel Money</option>
                </select>

            </div>

            <button
                type="button"
                class="btn btn-success w-100 py-3 fw-bold"
                onclick="startPayment()"
            >
                Confirmer le paiement
            </button>

        </form>

        <div
            class="success-message text-center mt-4"
            id="paymentSuccess"
        >

            <div class="alert alert-success">

                <h4>✅ Numéro vérifié</h4>

                <p>
                    Une demande de paiement a été générée.
                </p>

                <p>
                    Veuillez confirmer le paiement
                    sur votre téléphone.
                </p>

                <hr>

                <strong>
                    Référence : EDC-2026-001
                </strong>

            </div>

        </div>

    </div>

</div>

<script>

function verifyPhone(){

    const numero =
        document.getElementById('phoneNumber').value;

    const regex =
        /^(05|06)[0-9]{7}$/;

    const message =
        document.getElementById('phoneMessage');

    if(numero.length === 0){

        message.innerHTML = "";

        return;
    }

    if(regex.test(numero)){

        message.innerHTML =
        '<span class="text-success fw-bold">✅ Numéro valide</span>';

    }else{

        message.innerHTML =
        '<span class="text-danger fw-bold">❌ Format invalide</span>';

    }
}

function startPayment(){

    const numero =
        document.getElementById('phoneNumber').value;

    const regex =
        /^(05|06)[0-9]{7}$/;

    if(!regex.test(numero)){

        alert("Veuillez saisir un numéro valide.");

        return;
    }

    document.getElementById(
        'paymentSuccess'
    ).style.display = 'block';

    window.scrollTo({
        top:document.body.scrollHeight,
        behavior:'smooth'
    });

}

</script>

</body>
</html>