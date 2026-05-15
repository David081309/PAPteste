import smtplib
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText
import sys

sender_email = "andreventuraoriginal@gmail.com"
receiver_email = "andreventuraoriginal@gmail.com"
nome = sys.argv[1]
email = sys.argv[2] 
assunto = sys.argv[3]
mensagem = sys.argv[4]
password = "sapa mncy vbpe zylc"

msg = MIMEMultipart()
msg['From'] = sender_email
msg['To'] = receiver_email
msg['Subject'] = assunto

body= f"""
Novo contacto recebido pelo site.

Nome: {nome}
Email: {email}
Assunto: {assunto}

Mensagem:
{mensagem}
"""

msg.attach(MIMEText(body, 'plain', 'utf-8'))

server = smtplib.SMTP('smtp.gmail.com', 587)
server.starttls()
server.login(sender_email, password)
server.sendmail(sender_email, receiver_email, msg.as_string())
server.quit()
print("E-mail enviado com sucesso!")