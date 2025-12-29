<?php

include 'login.php';

include 'bd.php';

$sql=" select * from utilisateur where idEtat = 2" ;
 $res = mysqli_query($conn,$sql) ;
$tab = array() ;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin page</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/style2.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="G1DSk7sgQIibRElf9ncIZFU5ZKZOlVtgR5KU5g7c">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@9.17.2/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
 
    
  <header>
    <div class="logo">       
      <a href="index.php" style="color: var( --gold);text-decoration: none;">MyBank</a>
    
    </div>
    <nav>
      <a href="index.html">Accueil</a>
      <a href="compte.html">Compte</a>
      <a href="transaction.html">Transactions</a>
      <a href="paiement.html">Paiement</a>
      <a href="contact.html">Contact</a>
      <a href="index.html">Déconnexion</a>
    </nav>
  </header>



   











     
<div class="container mt-5" id="container" ><center><b>
      <h2 class="mb-4" style="color: #ff6363; font-weight: bold;">Tableau des employe</h2></b></center>
      <table class="table table-striped">
          <thead>
              <tr>
                  <th>Nom Complet</th>
                  <th>Email</th>
                  <th>Domaines</th>
                  <th>Supprimer</th>
                  
              </tr>
          </thead>

          <?php
      
      while($row = mysqli_fetch_row($res)) {
          $tab[] = $row ;
          $num=$row[0];
          $sql2=" select * from domaine where idDomaine = .$row[7]" ;
          $res2 = mysqli_query($conn,$sql2) ;
          $tab2 = array() ;
          
              echo "<tbody><tr>";
              echo " <td> $row[1] $row[2]  </td>";
              echo "<td> $row[3]  </td>" ;
             
              echo "<td> $row[7] </td>" ;
              echo "<td><a href='supp.php?num=$num'' onclick='return confirmDelete()'> <i class='fa-solid fa-trash' style='font-size: 20px; color: #ff6363;'></i></a></td>";
            }
        
    mysqli_close($conn);

    ?>
          
              
          </tbody>
      </table>
  </div>
  <div>

  </div>
</div>

</div>


    <!-- start footer-->
<footer>
  <div class="container">
  <div class="main-content">
    <div class="left box">
      <h2>À PROPOS</h2>
      <div class="content pt-3">
        <p>
          Notre site e-learning est une plateforme en ligne qui offre des cours et exercices dans divers domaines. Les utilisateurs peuvent
           accéder à du contenu interactif pour apprendre à leur propre rythme, n'importe où et n'importe quand.</p>
       
      </div>
    </div>

    <div class="center box">
      <h2>RESEAUX SOCIAUX</h2>
      <div class="content pt-3">
        <div>           
            <a target="_blanc" href="" class="fab fa-facebook-f" style="color: #ffffff;"><span id="rs">E-learning</span></a>
        </div>
        <div class="pt-1">
          <a target="_blanc" href=""class="fab fa-instagram" style="color: #ffffff;"><span id="rs" >E-learning</span></a>
        </div>
        <div class="pt-1">
          <a target="_blanc" href="" class="fab fa-twitter" style="color: #ffffff;"><span id="rs">E-learning</span></a>
        </div>
      </div>
    </div>

    <div class="right box">
      <h2>SERVICE </h2>
      <div class="content">
        <p class="text-light"> <i class="fas fa-headset text-danger" style="font-size: 35px;margin-right: 5px;"></i>
          Si vous souhaitez des informations sur quelque chose, n'hésitez pas à nous contacter. </p>
      </div>
    </div>
  </div>
  <div class="bottom">
    <center>
      <span class="credit">Created By Hafsa Maryem</span> <span
        class="far fa-copyright"></span><span> 2024 </span> </center>
  </div>
</div>
</footer>



<script>
function confirmDelete() {
    return confirm("etes-vous sùr de supprimer cet employee ?");
}
</script>
    

</html>