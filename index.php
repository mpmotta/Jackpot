<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="UTF-8">
			<title>Jackpot</title>
			<link href="jackpot.css" rel="stylesheet" />
		</head>
	<body onLoad="play()">
		  <div class="jackpot">	
			<div class="row">	
				<div class="icons left">
					<div id="show1">
						<?php
							$x1 = rand(1,8);	
							echo "<img src='$x1.png' />";
						?>
					</div>
				</div>
				<div class="icons center">
					<div id="show2">
						<?php
							$x2 = rand(1,8);	
							echo "<img src='$x2.png' />";
						?>
					</div>	
				</div>
				<div class="icons right">
					<div id="show3">
						<?php
							$x3 = rand(1,8);	
							echo "<img src='$x3.png' />";
						?>
					</div>
				</div>
			</div>
			<button id="jogar"  onclick="reload()">JOGAR!</button>

			<?php
				if($x1 == $x2 && $x2 == $x3){
					echo "<h1>VOCÊ GANHOU!</h1>";
				}
			?>
		  </div>
			
		  
	<script>
		function play(){ 

		var a = document.getElementsByClassName("left");
		var b = document.getElementsByClassName("center");
		var c = document.getElementsByClassName("right");
		a[0].style.animationPlayState='running';
		b[0].style.animationPlayState='running';
		c[0].style.animationPlayState='running';
	
		var x = document.getElementById("show1");
		setTimeout(function(){x.style.display = "block"}, 2000);
		
		var y = document.getElementById("show2");
		setTimeout(function(){y.style.display = "block"}, 4000);
		
		var z = document.getElementById("show3");
		setTimeout(function(){z.style.display = "block"}, 6000);
		}
	</script>

	<script>
		function reload() {
			location.reload();
		}
	</script>

	</body>
</html> 