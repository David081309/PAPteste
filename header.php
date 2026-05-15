import smtplib
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText
import sys

sender_email = "andreventuraoriginal@gmail.com"
receiver_email = sys.argv[1]
token = sys.argv[2]
password = "sapa mncy vbpe zylc"

msg = MIMEMultipart()
msg['From'] = sender_email
msg['To'] = receiver_email
msg['Subject'] = 'Token de verificação ElectroLuz'
msg.attach(MIMEText(f'O teu token de verificação é: {token}', 'plain', 'utf-8'))

server = smtplib.SMTP('smtp.gmail.com', 587)
server.starttls()
server.login(sender_email, password)
server.sendmail(sender_email, receiver_email, msg.as_string())
server.quit()
print('Token enviado com sucesso!')