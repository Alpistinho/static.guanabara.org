<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<title>Boletins Antigos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
A:link {text-decoration:none;}
A:visited {text-decoration:none;}
A:hover {text-decoration:underline;}
-->
</style>
</head>
<body bgcolor="#FFFFFF">

<div align="center">
<b><font color="#999999">Selecione o ano e o mês</font></b><br>

<?
  $ano = $_GET["ano"];
  if ($ano == 0) $ano = date("Y");
?>

<form name=frm action=boletim.php method=get>

<table width="170" border="0" cellspacing="0" cellpadding="0">
<tr><td>
<div align="center" class="texto">

	<select name="ano" onchange="submit();">
		<option value="<? echo date("Y"); ?>" ><? echo date("Y"); ?></option>
		<? for ($iAno = date("Y")-1; $iAno >= 1960; $iAno--) {
			echo "<option value=" . $iAno;
                     if ($iAno == $ano) echo " selected";
			echo " >" . $iAno . "</option>";
		} ?>
	</select>

</div>
</td></tr>
</table>

</form>


<? if ($ano >= 2010) { ?>

<table width="600" border="1" cellspacing="1" cellpadding="2" bordercolor="#FFFFFF" bgcolor="#55AAFF">
<tr valign="middle" align="center"> 
<td class="texto2"><b><a href="boletimX.php?ano=&mes=01" target="contentFrame"><font color="#FFFFFF">JAN</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=02" target="contentFrame"><font color="#FFFFFF">FEV</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=03" target="contentFrame"><font color="#FFFFFF">MAR</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=04" target="contentFrame"><font color="#FFFFFF">ABR</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=05" target="contentFrame"><font color="#FFFFFF">MAI</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=06" target="contentFrame"><font color="#FFFFFF">JUN</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=07" target="contentFrame"><font color="#FFFFFF">JUL</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=08" target="contentFrame"><font color="#FFFFFF">AGO</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=09" target="contentFrame"><font color="#FFFFFF">SET</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=10" target="contentFrame"><font color="#FFFFFF">OUT</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=11" target="contentFrame"><font color="#FFFFFF">NOV</font></a></b></td>
<td class="texto2"><b><a href="boletimX.php?ano=&mes=12" target="contentFrame"><font color="#FFFFFF">DEZ</font></a></b></td>
</tr>
</table>

<? } else { ?>

<table width="600" border="1" cellspacing="1" cellpadding="2" bordercolor="#FFFFFF" bgcolor="#55AAFF">
<tr valign="middle" align="center"> 
<td class="texto2"><b><a href="boletins/boletim-01.htm" target="contentFrame"><font color="#FFFFFF">JAN</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-02.htm" target="contentFrame"><font color="#FFFFFF">FEV</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-03.htm" target="contentFrame"><font color="#FFFFFF">MAR</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-04.htm" target="contentFrame"><font color="#FFFFFF">ABR</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-05.htm" target="contentFrame"><font color="#FFFFFF">MAI</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-06.htm" target="contentFrame"><font color="#FFFFFF">JUN</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-07.htm" target="contentFrame"><font color="#FFFFFF">JUL</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-08.htm" target="contentFrame"><font color="#FFFFFF">AGO</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-09.htm" target="contentFrame"><font color="#FFFFFF">SET</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-10.htm" target="contentFrame"><font color="#FFFFFF">OUT</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-11.htm" target="contentFrame"><font color="#FFFFFF">NOV</font></a></b></td>
<td class="texto2"><b><a href="boletins/boletim-12.htm" target="contentFrame"><font color="#FFFFFF">DEZ</font></a></b></td>
</tr>
</table>

<? } ?>

</div>
<br>

<iframe width=100% height=450px name="contentFrame" src="boletim02.htm"></iframe>

</body>
<script>'undefined'=== typeof _trfq || (window._trfq = []);'undefined'=== typeof _trfd && (window._trfd=[]),_trfd.push({'tccl.baseHost':'secureserver.net'},{'ap':'cpsh-oh'},{'server':'p3plzcpnl509269'},{'dcenter':'p3'},{'cp_id':'10359045'},{'cp_cl':'8'}) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.</script><script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script></html>
