<html>
<head>
<title><?php include("../layout/titulos.htm"); ?></title>
<meta name="keywords" content="Álcool Açúcar Cana-de-Açúcar Produtores Usinas Destilarias Paraná Etanol Consecana Cana">
<?php include("../layout/menu_script.htm"); ?>
<link href="../layout/layout.css" rel="stylesheet" type="text/css">
</head>
<body leftmargin="0" topmargin="0" class="fundo" <?php include("../layout/carrega_img.htm"); ?>>
<table width="779" height="645" border="0" cellpadding="0" cellspacing="0">
  <tr valign="bottom">
    <td height="110" colspan="2"><?php include("../layout/formulario.htm"); ?>
    </td>
  </tr>
  <tr valign="bottom">
    <td height="35" colspan="2"><div align="right">
        <?php include("../layout/menu_horizontal.htm"); ?></div>
    </td>
  </tr>
  <tr valign="bottom">
    <td height="0" colspan="2"><div align="right">
        <p>&nbsp;</p>
      </div>
    </td>
  </tr>
  <tr>
    <td width="180" height="481" valign="top"><?php include("../layout/menu_vertical.htm"); ?>&nbsp;</td>
    <td width="599" valign="top" class="mapa"><div align="center">
        <table width="90%" border="0">
          <tr>
            <td width="90%" height="672" valign="top"><div align="center">
              <div align="justify">
                  <div align="justify">
                    <div align="center">
                      <div align="center">
                        <p align="center"><font color="006600" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong>Cadastro
                        de Curr&iacute;culos</strong></font></p>
                        <form action="sendmail.php" method="post" name="Site">
                          <table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
                            <tr>
                              <td colspan="2"><div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2"><strong>Dados
                                        Pessoais</strong></font></font><font size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></div>
                              </td>
                            </tr>
                            <tr>
                              <td width="18%"><div align="left"><strong><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2">Nome: </font></font></strong></div>
                              </td>
                              <td width="82%"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Nome" type="text" id="Nome" size="50" maxlength="200">
                              </font></td>
                            </tr>
                            <tr>
                              <td><div align="left"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Idade:</strong></font></font></font></div>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Idade" type="text" id="Idade" size="15" maxlength="15">
                              </font></td>
                            </tr>
                            <tr>
                              <td><strong><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2">Profiss&atilde;o: </font></font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Profiss&atilde;o" type="text" id="Profiss&atilde;o" size="50" maxlength="200">
                              </font></td>
                            </tr>
                            <tr>
                              <td><div align="left"><strong><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2">Forma&ccedil;&atilde;o:</font></font></strong></div>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <select name="Forma&ccedil;&atilde;o" id="Forma&ccedil;&atilde;o">
                                  <option>Ensino M&eacute;dio Completo
                                  <option>Superior Incompleto
                                  <option>Superior Completo
                                  <option>P&oacute;s-Graduado
                                </select>
                              </font></td>
                            </tr>
                            <tr>
                              <td><strong><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2">Objetivo: </font></font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Objetivo" type="text" id="Objetivo" size="50" maxlength="200">
                              </font></td>
                            </tr>
                            <tr>
                              <td><div align="left"><strong><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2">&Aacute;rea:</font></font></strong></div>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <select name="&Aacute;rea" id="&Aacute;rea">
                                  <option>Administra&ccedil;&atilde;o
                                  <option>Ind&uacute;stria
                                  <option>Outros Setores
                                  <option>Agr&iacute;cola / Rural
                                </select>
                              </font></td>
                            </tr>
                            <tr>
                              <td colspan="2"><div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2"><strong>&Uacute;ltimas
                                        Experi&ecirc;ncias Profissionais</strong></font></font><font size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></div>
                              </td>
                            </tr>
                            <tr>
                              <td><p><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong><em>Empresa
                                        01:</em></strong></font></p>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Empresa1" type="text" id="Empresa1" size="50" maxlength="80">
                              </font></td>
                            </tr>
                            <tr>
                              <td><p><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> Fun&ccedil;&atilde;o:</font></p>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Fun&ccedil;&atilde;o1" type="text" id="Fun&ccedil;&atilde;o1" size="30" maxlength="30">
                              </font></td>
                            </tr>
                            <tr>
                              <td><div align="left"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Data
                                        de Deslig.:</font></font></font></div>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Desl1" type="text" id="Desl1" size="15" maxlength="15">
                              </font></td>
                            </tr>
                            <tr>
                              <td><p><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong><em>Empresa
                                        02:</em></strong></font></p>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Empresa2" type="text" id="Empresa2" size="50" maxlength="80">
                              </font></td>
                            </tr>
                            <tr>
                              <td><p><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Fun&ccedil;&atilde;o:</font></p>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Fun&ccedil;&atilde;o2" type="text" id="Fun&ccedil;&atilde;o2" size="30" maxlength="30">
                              </font></td>
                            </tr>
                            <tr>
                              <td><div align="left"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Data
                                        de Deslig.:</font></font></font></div>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Data2" type="text" id="Data2" size="15" maxlength="15">
                              </font></td>
                            </tr>
                            <tr>
                              <td><p><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong><em>Empresa
                                        03:</em></strong></font></p>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Empresa3" type="text" id="Empresa3" size="50" maxlength="80">
                              </font></td>
                            </tr>
                            <tr>
                              <td><p><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Fun&ccedil;&atilde;o:</font></p>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Fun&ccedil;&atilde;o3" type="text" id="Fun&ccedil;&atilde;o3" size="30" maxlength="30">
                              </font></td>
                            </tr>
                            <tr>
                              <td><div align="left"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Data
                                        de Deslig.:</font></font></font></div>
                              </td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Data3" type="text" id="Data3" size="15" maxlength="15">
                              </font></td>
                            </tr>
                            <tr>
                              <td colspan="2"><div align="center"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Contato</font></strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"></font></div>
                              </td>
                            </tr>
                            <tr>
                              <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Endere&ccedil;o:&nbsp;</font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Endere&ccedil;o" type="text" id="Endere&ccedil;o" size="50" maxlength="80">
&nbsp;</font></td>
                            </tr>
                            <tr>
                              <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Cidade:&nbsp;</font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Cidade" type="text" id="Cidade" size="30" maxlength="30">
&nbsp;</font></td>
                            </tr>
                            <tr>
                              <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Estado:&nbsp;</font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Estado" type="text" id="Estado" size="15" maxlength="15">
&nbsp;</font></td>
                            </tr>
                            <tr>
                              <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Telefones:&nbsp;</font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="Telefone" type="text" id="Telefone" size="50" maxlength="80">
                              </font></td>
                            </tr>
                            <tr>
                              <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">E-mail:&nbsp;</font></strong></td>
                              <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
                                <input name="E-mail" type="text" id="E-mail" size="50" maxlength="80">
&nbsp;</font></td>
                            </tr>
                            <tr>
                              <td colspan="2"><div align="center"> <br>
				      <input name="subject" type="hidden" value="Cadastro de curriculum">
                                      <input name="redirect" type="hidden" value="http://www.alcopar.org.br/empregos/confirma.php">
                                      <input name="recipient" type="hidden" value="suporte@alcopar.org.br">
                                      <input type="submit" value="Enviar" name="submit">
                                      <input type="reset" value="Limpar" name="reset">
                                </div>
                              </td>
                            </tr>
                          </table>
                        </form>
                      </div>
                    </div>
                  </div>
              </div>
                </div>
            </td>
          </tr>
        </table>
      </div>
    </td>
  </tr>
</table>
</body>
</html>
