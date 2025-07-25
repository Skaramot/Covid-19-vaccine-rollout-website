<?php
require_once 'database.php';

$score = 0;
foreach($_POST['questionId'] as $questionId) 
{
    //Find The Correct Answer Id
    $stm = $con->prepare("select * from answer where correct = 1 and question_Id = ".$questionId);
    $stm->execute();
    $answer = $stm->fetch(PDO::FETCH_OBJ);

    if($answer->id == $_POST['question_'.$questionId]) 
    {
        $score++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .body{
            background: #fafafa;
        }
        .quiz{
            position: relative;
            align: center;
            background:#9b99fd;
            border-radius:5px;
            top: 50%;
            width:40%;
            margin-left: 150px;
        }
        .quiz h3{
            font-weight: bold;
        }
        a{
            color: #120e53;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 15px;
}
        }
        li{
            list-style-type: none;
        }
    </style>
</head>
<body>
    <div class="quiz">
        <h3>RESULT</h3>
        Score: <?php echo $score; ?>
        <li><p class="link"><a href="userdash.php">Return to Dashboard</a></p></li>
    </div>
    
</body>
</html>
