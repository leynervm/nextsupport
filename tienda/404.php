<style>

/*@import url(https://fonts.googleapis.com/css?family=Fascinate);*/

@font-face {
  font-family: "Agency FB"; 
  src: url("fonts/AgencyFb/Agency-FB-V2.eot"); 
  src: url("fonts/AgencyFb/Agency-FB-V2.eot?#iefix") format("embedded-opentype"), 
  url("fonts/AgencyFb/Agency-FB-V2.woff2") format("woff2"), 
  url("fonts/AgencyFb/Agency-FB-V2.woff") format("woff"), 
  url("fonts/AgencyFb/Agency-FB-V2.ttf") format("truetype"), 
  url("fonts/AgencyFb/Agency-FB-V2.svg#Agency FB") format("svg");
}

body {
	background: rgb(255,255,255);
	background: linear-gradient(180deg, rgba(255,255,255,1) 0%, rgba(13,133,133,0.2) 100%);
	background-repeat: no-repeat;
	background-attachment: fixed;
}


.error {
	position: relative;
	display: flex;
	align-content: center;
	justify-content: space-around;
	height: auto;
	font-weight: bold;

	/*box-shadow: 0 0 0 .2rem #CCC;*/
}

.error > span {
	font-family: "Agency FB";
	font-size: 30em;
	text-transform: uppercase;
	color: #0D8585;
	text-shadow: 20px 25px .09rem #555;
	font-style: italic;
}

.error .mid {
	/*color: #0D8585;*/
	font-size: 6em;
	position: absolute;
	top: 25%;
	left: 10%;
	color: #F74545;
	letter-spacing: 1px;
	text-shadow: 10px 10px .09rem #5F2501;
}

.error .texterror {
	font-size: 6em;
	position: absolute;
	bottom: 20%;
	right: 0;
	color: #F74545;
	letter-spacing: 1px;
	text-shadow: 10px 10px .09rem #5F2501;
}

.error .texterror i {
	/*text-shadow: 10px 10px .09rem #555;*/
}


@media (max-width:900px){

	.error > span {
		font-size: 20em;
	}
}

@media (max-width:768px){

	.error > span {
		font-size: 15em;
		text-shadow: 8px 8px .09rem #5F2501;
	}

	.error .mid, .error .texterror {
		font-size: 2em;
		text-align: center;

	}
}

@media (max-width:569px){

	.error > span {
		font-size: 10em;
	}

	.error .mid, .error .texterror {
		width: 100%;
		bottom: -10%;
		text-shadow: 5px 5px .09rem #5F2501;
	}

	.error .mid{
		display: none;
	}

	
}


</style>

<div class="contenedor error">
	<span class='one'>4</span>
	<span class='two'>0</span>
	<span class='three'>4</span>
	<span class='mid'>ops !</span>
	<span class='texterror'>not found <i class="fa fa-exclamation-triangle"></i></span>
</div>

	
