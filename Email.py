import mysql.connector
import bcrypt

DB_HOST = "localhost"
DB_USER = "root"
DB_PASSWORD = ""
DB_NAME = "PAProjeto16"


def get_connection(with_database=True):
    config = {
        "host": DB_HOST,
        "user": DB_USER,
        "password": DB_PASSWORD
    }
    if with_database:
        config["database"] = DB_NAME
    return mysql.connector.connect(**config)


def criar_base_de_dados():
    cnx = get_connection(with_database=False)
    cur = cnx.cursor()
    cur.execute(f"CREATE DATABASE IF NOT EXISTS {DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")
    cnx.commit()
    cur.close()
    cnx.close()


def criar_tabelas():
    cnx = get_connection()
    cur = cnx.cursor()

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

    cnx.commit()
    cur.close()
    cnx.close()


def inserir_dados_iniciais():
    cnx = get_connection()
    cur = cnx.cursor()

    cur.execute("SELECT COUNT(*) FROM servicos")
    if cur.fetchone()[0] == 0:
        servicos = [
            ("Instalações elétricas", "Montagem de quadros, tomadas, cablagem e iluminação.", 75.00, 1),
            ("Manutenção preventiva", "Verificação e manutenção de sistemas elétricos.", 50.00, 1),
            ("Reparações urgentes", "Diagnóstico e resolução rápida de avarias.", 90.00, 1),
        ]
        cur.executemany(
            "INSERT INTO servicos (titulo, descricao, preco_base, ativo) VALUES (%s, %s, %s, %s)",
            servicos
        )

    cur.execute("SELECT COUNT(*) FROM produtos")
    if cur.fetchone()[0] == 0:
        produtos = [
            ("Lâmpada LED 12W", "Lâmpada económica e durável.", 4.99, 40, 1),
            ("Disjuntor 16A", "Proteção para circuito residencial.", 12.50, 25, 1),
            ("Tomada dupla", "Tomada branca para instalação interior.", 6.90, 60, 1),
        ]
        cur.executemany(
            "INSERT INTO produtos (nome, descricao, preco, stock, ativo) VALUES (%s, %s, %s, %s, %s)",
            produtos
        )

    cur.execute("SELECT COUNT(*) FROM utilizadores WHERE email = %s", ("admin@electroluz.pt",))
    if cur.fetchone()[0] == 0:
        password_hash = bcrypt.hashpw("admin123".encode("utf-8"), bcrypt.gensalt()).decode("utf-8")
        cur.execute(
            "INSERT INTO utilizadores (username, password, email, role, token, verify) VALUES (%s, %s, %s, %s, %s, %s)",
            ("admin", password_hash, "admin@electroluz.pt", "admin", None, 1)
        )

    cnx.commit()
    cur.close()
    cnx.close()


def inicializar_bd():
    criar_base_de_dados()
    criar_tabelas()
    inserir_dados_iniciais()
    print(f"Base de dados '{DB_NAME}' criada e inicializada com sucesso.")


if __name__ == "__main__":
    inicializar_bd()