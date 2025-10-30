<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Delius&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
    <title>Unit Converter</title>
    <style>
        .main {
            border: 1px solid black;
        }
    </style>
</head>

<body>
    <div class="main">
        <h2 class="title">Unit Converter</h2>
        <p class="para" hidden>dog</p>
        <button class="unit-tile" onclick="showForm('weight-form');">Weight</button>
        <button class="unit-tile" onclick="showForm('length-form');">Length</button>
        <button class="unit-tile" onclick="showForm('temp-form');">Temperature</button>
        <div class="weight">
            <form action="index.php" class="unit-form" method="POST" id="weight-form">
                <label for="length">Enter the Weight to convert:</label> <br />
                <input type="number" step="0.001" name="unit" id="weight" required><br />
                <label for="confrom">Unit to convert from:</label> <br />
                <select name="confrom" class="confrom" id="confrom" required>
                    <option value=""></option>
                    <option>kilograms</option>
                    <option>pounds</option>
                </select><br />
                <label for="conto">Unit to convert to:</label> <br />
                <select name="conto" class="conto" id="conto" required>
                    <option value=""></option>
                    <option>kilograms</option>
                    <option>pounds</option>
                </select><br />
                <input type="submit" name="submit">
            </form>
            <form action="index.php" class="unit-form" method="POST" id="length-form" style="display: none;">
                <label for="">Enter the Length to convert:</label> <br />
                <input type="number" step="0.001" name="unit" required><br />
                <label for="confrom">Unit to convert from:</label> <br />
                <select name="confrom" class="confrom" id="confrom" required>
                    <option value=""></option>
                    <option>meter</option>
                    <option>foot</option>
                </select><br />
                <label for="conto">Unit to convert to:</label> <br />
                <select name="conto" class="conto" id="conto" required>
                    <option value=""></option>
                    <option>meter</option>
                    <option>foot</option>
                </select><br />
                <input type="submit" name="submit">
            </form>
            <form action="index.php" class="unit-form" method="POST" id="temp-form" style="display: none;">
                <label for="">Enter the Temperature to convert:</label> <br />
                <input type="number" step="0.001" name="unit" required><br />
                <label for="confrom">Unit to convert from:</label> <br />
                <select name="confrom" class="confrom" id="confrom" required>
                    <option value=""></option>
                    <option>celcius</option>
                    <option>fahreint</option>
                </select><br />
                <label for="conto">Unit to convert to:</label> <br />
                <select name="conto" class="conto" id="conto" required>
                    <option value=""></option>
                    <option>celcius</option>
                    <option>fahreint</option>
                </select><br />
                <input type="submit" name="submit">
            </form>
        </div>
        <p></p>
    </div>
    <script>
        function showForm(formId) {
            const forms = document.querySelectorAll('.unit-form');

            forms.forEach(form => {
                form.style.display = 'none';
            });

            const formById = document.getElementById(formId);
            if (formById) {
                formById.style.display = 'block';
            }
        }
    </script>
</body>

</html>
<?php
$unit = $_POST['unit'];
$converTo = $_POST['conto'];
$conertFrom = $_POST['confrom'];
$conversion = $conertFrom . "To" . $converTo;
$newunit = "";

//weight
function kiloToPound(float $unit)
{
    return 2.2 * $unit;
}
function poundToKilo(float $unit)
{
    return $unit / 2.2;
}

//temperature
function cToF(float $unit)
{
    return ($unit * 1.8) + 32;
}
function fToC(float $unit)
{
    return ($unit - 32) * (5 / 9);
}

//length
function meterToFoot(float $unit)
{
    return $unit * 3.280;
}
function footToMeter(float $unit)
{
    return $unit * 0.3048;
}

switch ($conversion) {
    case "poundsTokilograms":
        $newunit = poundToKilo($unit);
        echo "The Reuslt of you calculation<br/>";
        echo $unit . " " . $conertFrom . " to " . $newunit . " " . $converTo . "<br />";
        break;
    case "kilogramsTopounds":
        $newunit = kiloToPound($unit);
        echo "The Reuslt of you calculation<br/>";
        echo $unit . " " . $conertFrom . " to " . $newunit . " " . $converTo . "<br />";
        break;
    case "celciusTofahreint":
        $newunit = cToF($unit);
        echo "The Reuslt of you calculation<br/>";
        echo $unit . " " . $conertFrom . " to " . $newunit . " " . $converTo . "<br />";
        break;
    case "fahreintTocelcius":
        $newunit = fToC($unit);
        echo "The Reuslt of you calculation<br/>";
        echo $unit . " " . $conertFrom . " to " . $newunit . " " . $converTo . "<br />";
        break;
    case "footTometer":
        $newunit = meterToFoot($unit);
        echo "The Reuslt of you calculation<br/>";
        echo $unit . " " . $conertFrom . " to " . $newunit . " " . $converTo . "<br />";
        break;
    case "meterTofoot":
        $newunit = footToMeter($unit);
        echo "The Reuslt of you calculation<br/>";
        echo $unit . " " . $conertFrom . " to " . $newunit . " " . $converTo . "<br />";
        break;
    default:
        echo "Can not change " . $conertFrom . " to " . $converTo . "<br />";
        break;
}
?>