

<?php
require('top.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Responsive Card Design</title>
<style>
    .cardsCls {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }
    .card {
        border: 1px solid lightgray;
        border-radius: 10px;
        box-shadow: 2px 2px 2px #ccc;
        padding: 10px;
    }
    /* Responsive CSS */
    @media screen and (max-width: 768px) {
        .cardsCls {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }
    @media screen and (max-width: 576px) {
        .cardsCls {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }
        .card {
            padding: 8px;
        }
    }
</style>
</head>
<body>
<div class="content pb-0">
    <div class="orders">
       <div class="row">
          <div class="col-xl-12">
             <div class="card">
                <div class="card-body">
                   <h4 class="box-title">Dashboard</h4>
                   <div class="cardsCls">
                    <div class="card"><h1>Company</h1><h3 >1200</h3></div>
                    <div class="card"><h1>Company</h1><h3>1200</h3></div>
                    <div class="card"><h1>Company</h1><h3>1200</h3></div>
                    <div class="card"><h1>Company</h1><h3>1200</h3></div>
                   </div>
                </div>
            </div>
          </div>
       </div>
    </div>
</div>
</body>
</html>
<?php
require('footer.php');
?>

