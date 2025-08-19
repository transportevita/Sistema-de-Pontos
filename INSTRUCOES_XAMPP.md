# Instruções de Configuração do XAMPP - Sistema de Controle de Ponto

## 1. Instalação do XAMPP

1. Baixe o XAMPP do site oficial: https://www.apachefriends.org/
2. Execute o instalador e siga as instruções
3. Certifique-se de instalar Apache, MySQL e PHP

## 2. Configuração Inicial

### 2.1 Iniciar os Serviços
1. Abra o XAMPP Control Panel
2. Inicie o Apache (clique em "Start")
3. Inicie o MySQL (clique em "Start")
4. Verifique se ambos estão com status "Running" (verde)

### 2.2 Verificar Instalação
1. Abra o navegador e acesse: http://localhost
2. Você deve ver a página inicial do XAMPP
3. Acesse: http://localhost/phpmyadmin para verificar o phpMyAdmin

## 3. Configuração do Projeto

### 3.1 Copiar Arquivos do Projeto
1. Navegue até a pasta de instalação do XAMPP (geralmente C:\xampp no Windows)
2. Vá para a pasta `htdocs`
3. Crie uma pasta chamada `sistema_ponto`
4. Copie todos os arquivos do projeto para `C:\xampp\htdocs\sistema_ponto\`

Estrutura final:
```
C:\xampp\htdocs\sistema_ponto\
├── frontend/
│   └── index.html
├── backend/
│   ├── config.php
│   ├── funcionarios.php
│   ├── cadastro_horas.php
│   ├── extras_compensatorias.php
│   ├── justificativas.php
│   ├── a_pagar.php
│   ├── folga_compensatoria.php
│   ├── folga_solicitada.php
│   ├── test_connection.php
│   └── .htaccess          # ATUALIZADO: Sem ServerTokens
├── database/
│   └── create_database.sql
```

### 3.2 Configurar o Banco de Dados

1. Acesse http://localhost/phpmyadmin
2. Clique em "Importar" no menu superior
3. Clique em "Escolher arquivo" e selecione o arquivo `create_database.sql`
4. Clique em "Executar"
5. Verifique se o banco `sistema_ponto` foi criado com todas as tabelas

### 3.3 Verificar Conexão
1. Acesse: http://localhost/sistema_ponto/backend/test_connection.php
2. Se aparecer "Conexão com banco de dados OK!", a configuração está correta

## 4. Acessar o Sistema

### 4.1 Frontend
- Acesse: http://localhost/sistema_ponto/frontend/index.html
- Esta é a interface principal do sistema

### 4.2 APIs Backend (para testes)
- Funcionários: http://localhost/sistema_ponto/backend/funcionarios.php
- Cadastro de Horas: http://localhost/sistema_ponto/backend/cadastro_horas.php
- Extras Compensatórias: http://localhost/sistema_ponto/backend/extras_compensatorias.php
- Justificativas: http://localhost/sistema_ponto/backend/justificativas.php
- A Pagar: http://localhost/sistema_ponto/backend/a_pagar.php
- Folga Compensatória: http://localhost/sistema_ponto/backend/folga_compensatoria.php
- Folga Solicitada: http://localhost/sistema_ponto/backend/folga_solicitada.php

## 5. Configurações Avançadas (Opcional)

### 5.1 Configurar Virtual Host
Para acessar o sistema via um domínio personalizado (ex: sistema-ponto.local):

1. Edite o arquivo `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Adicione:
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/sistema_ponto"
    ServerName sistema-ponto.local
    <Directory "C:/xampp/htdocs/sistema_ponto">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Edite o arquivo `C:\Windows\System32\drivers\etc\hosts` (como administrador)
4. Adicione: `127.0.0.1 sistema-ponto.local`
5. Reinicie o Apache
6. Acesse: http://sistema-ponto.local

### 5.2 Configurar HTTPS (Opcional)
1. No XAMPP Control Panel, clique em "Config" ao lado do Apache
2. Selecione "httpd-ssl.conf"
3. Configure o certificado SSL conforme necessário

## 6. Solução de Problemas

### 6.1 Erro de Conexão com Banco
- Verifique se o MySQL está rodando
- Confirme as credenciais no arquivo `config.php`
- Verifique se o banco `sistema_ponto` existe

### 6.2 Erro 404 nas APIs
- Verifique se os arquivos PHP estão na pasta correta
- Confirme se o Apache está rodando
- Verifique as permissões dos arquivos

### 6.3 Erro de CORS
- Os headers CORS já estão configurados no `config.php`
- Se persistir, verifique as configurações do Apache

### 6.4 Porta 80 ou 3306 em Uso
- No XAMPP Control Panel, clique em "Config" e altere as portas
- Ou pare outros serviços que estejam usando essas portas

## 7. Backup e Manutenção

### 7.1 Backup do Banco de Dados
1. Acesse phpMyAdmin
2. Selecione o banco `sistema_ponto`
3. Clique em "Exportar"
4. Escolha o formato SQL e clique em "Executar"

### 7.2 Backup dos Arquivos
- Faça cópia da pasta `C:\xampp\htdocs\sistema_ponto\`

## 8. Usuários de Teste

O sistema já vem com alguns funcionários de exemplo:
- João Silva (Matrícula: FUNC001)
- Maria Santos (Matrícula: FUNC002)
- Pedro Oliveira (Matrícula: FUNC003)

## 9. Suporte

Para dúvidas ou problemas:
1. Verifique os logs do Apache em `C:\xampp\apache\logs\error.log`
2. Verifique os logs do MySQL em `C:\xampp\mysql\data\`
3. Consulte a documentação oficial do XAMPP

