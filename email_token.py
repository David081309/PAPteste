import mysql.connector

DB_HOST = "localhost"
DB_USER = "root"
DB_PASSWORD = ""
DB_NAME = "PAProjeto"


def inicializar_bd():
    cnx = mysql.connector.connect(host=DB_HOST, user=DB_USER, password=DB_PASSWORD)
    cur = cnx.cursor()
    cur.execute(f"CREATE DATABASE IF NOT EXISTS {DB_NAME}")
    cnx.commit()
    cnx.database = DB_NAME

    cur.execute("""
        CREATE TABLE IF NOT EXISTS utilizadores (
            id_utilizadores INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            role ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
            token VARCHAR(10) DEFAULT NULL,
            verify TINYINT(1) DEFAULT 0 NOT NULL
        )
    """)

    cur.execute("""
        CREATE TABLE IF NOT EXISTS contactos (
            id_contacto INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL,
            assunto VARCHAR(255) DEFAULT NULL,
            mensagem TEXT,
            data_envio DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    """)

    cur.execute("""
        CREATE TABLE IF NOT EXISTS servicos (
            id_servico INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(150) NOT NULL,
            descricao TEXT,
            preco_base DECIMAL(10,2) DEFAULT 0,
            ativo TINYINT(1) DEFAULT 1
        )
    """)

    cur.execute("""
        CREATE TABLE IF NOT EXISTS pedidos_orcamento (
            id_pedido INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL,
            telefone VARCHAR(30) NOT NULL,
            servico_id INT NOT NULL,
            mensagem TEXT,
            estado VARCHAR(30) DEFAULT 'Pendente',
            data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (servico_id) REFERENCES servicos(id_servico)
        )
    """)

    cur.execute("""
        CREATE TABLE IF NOT EXISTS marcacoes (
            id_marcacao INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL,
            telefone VARCHAR(30) NOT NULL,
            data_servico DATE NOT NULL,
            hora_servico VARCHAR(10) NOT NULL,
            servico_id INT NOT NULL,
            observacoes TEXT,
            estado VARCHAR(30) DEFAULT 'Pendente',
            data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (servico_id) REFERENCES servicos(id_servico)
        )
    """)

    cur.execute("""
        CREATE TABLE IF NOT EXISTS produtos (
            id_produto INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(150) NOT NULL,
            descricao TEXT,
            preco DECIMAL(10,2) NOT NULL,
            stock INT DEFAULT 0,
            ativo TINYINT(1) DEFAULT 1
        )
    """)

    cur.execute("""
        CREATE TABLE IF NOT EXISTS avaliacoes (
            id_avaliacao INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL,
            estrelas INT NOT NULL,
            comentario TEXT NOT NULL,
            aprovado TINYINT(1) DEFAULT 0,
            data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    """)

    cur.execute("SELECT COUNT(*) FROM servicos")
    if cur.fetchone()[0] == 0:
        cur.executemany(
            "INSERT INTO servicos (titulo, descricao, preco_base, ativo) VALUES (%s,%s,%s,%s)",
            [
                ("Instalações elétricas", "Montagem de quadros, tomadas, cablagem e iluminação.", 75.00, 1),
                ("Manutenção preventiva", "Verificação e manutenção de sistemas elétricos.", 50.00, 1),
                ("Reparações urgentes", "Diagnóstico e resolução rápida de avarias.", 90.00, 1),
            ]
        )

    cur.execute("SELECT COUNT(*) FROM produtos")
    if cur.fetchone()[0] == 0:
        cur.executemany(
            "INSERT INTO produtos (nome, descricao, preco, stock, ativo) VALUES (%s,%s,%s,%s,%s)",
            [
                ("Lâmpada LED 12W", "Lâmpada económica e durável.", 4.99, 40, 1),
                ("Disjuntor 16A", "Proteção para circuito residencial.", 12.50, 25, 1),
                ("Tomada dupla", "Tomada branca para instalação interior.", 6.90, 60, 1),
            ]
        )

    cur.execute("SELECT COUNT(*) FROM utilizadores")
    if cur.fetchone()[0] == 0:
        import bcrypt
        password_hash = bcrypt.hashpw('admin123'.encode(), bcrypt.gensalt()).decode()
        cur.execute(
            "INSERT INTO utilizadores (username, password, email, role, verify) VALUES (%s,%s,%s,%s,%s)",
            ('admin', password_hash, 'admin@electroluz.pt', 'admin', 1)
        )

    cnx.commit()
    cur.close()
    cnx.close()

inicializar_bd()