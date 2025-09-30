<?
	// configuracao de variaveis antes de enviar o e-mail
    $formmailpl = TRUE; // envia e-mail como o sendmail.pl
    $maildomain = "laboratoriosaocamilo.com.br";    // domÃ­nio do cliente
    $mailfrom = "site@laboratoriosaocamilo.com.br";         // email remetente
    $mailfromname = "Site"; // nome do email rementente
	if ($formmailpl)
	{
		if ($_POST["recipient"])
		{
			if (strpos($_POST["recipient"], ";"))
				$mailto = explode(";", $_POST["recipient"]);
			elseif (strpos($_POST["recipient"], ","))
				$mailto = explode(";", $_POST["recipient"]);
			else $mailto = trim($_POST["recipient"]);
		}
		else
		{
			echo "Erro de configuração, campo [recipient] deve ser informado.";
			exit;
		}
		
		if ($_POST["subject"])
		{
			$mailtitle = $_POST["subject"];	
		}
		else
		{
			echo "Erro de configuração, campo [subject] deve ser informado.";
			exit;
		}		

		// procedimento para montar o corpo do e-mail, conforme formmail.pl
		if (is_array($_POST))
		{
			$mailbody = "<br>Dados do Formulário:<br><br>";
			foreach ($_POST as $key => $value)
			{
				if ($key != 'recipient' && $key != 'redirect' && $key != 'subject' && $key != 'Submit')
					$mailbody .= "<b>$key:</b>&nbsp;$value<br>";
			}
			$mailbody .= "<br>";
		}
	}
	else 
	{
		$mailto = "";		// destinatário do formulário
		$mailtitle = "";	// título do email
		$mailbody = "";		// conteúdo do e-mail
	}

	// ENVIA O E-MAIL USANDO O PHPMAILER
	require_once "phpmailer/class.phpmailer.php"; // carrega a biblioteca de envio de e-mail via SMTP
	
	$mail = new PHPMailer();
	
	$mail->IsSMTP(); // mandar via SMTP
	$mail->Host = "smtp.$maildomain"; // Seu servidor smtp
	$mail->SMTPAuth = true; // smtp autenticado
	$mail->Username = "site@$maildomain"; // usuÃ¡o deste servidor smtp
	$mail->Password = "etis"; // senha
	
	$mail->From = "$mailfrom";
	$mail->FromName = "$mailfromname";
	$mail->AddReplyTo($mailfrom);
	$mail->IsHTML(true); // send as HTML
	$mail->Subject = $mailtitle;

	if (is_array($mailto))
	{
		foreach ($mailto as $value)
		{
			$mail->AddAddress($value,'');		
		}
	}
	else $mail->AddAddress($mailto,'');		
	
	$mail->Body = $mailbody;
	$mail->AltBody = "";
	$ret = $mail->Send();
	
	if ($formmailpl && $_POST["redirect"])
	{
		header("Location: " . $_POST["redirect"]);	
	}
?>