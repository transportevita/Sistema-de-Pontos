# Sistema de Controle de Ponto

Sistema completo de gestão de funcionários e controle de ponto desenvolvido em PHP com MySQL e frontend em HTML/CSS/JavaScript.

## 📋 Funcionalidades

### Módulos Principais

1. **Cadastro de Funcionários**
   - Nome, CPF, Matrícula, Tipo, Data de Admissão, Data de Demissão, Situação

2. **Cadastro de Horas**
   - Matrícula, Nome, Data, Hora Entrada, Saída Intervalo, Volta Intervalo, Hora Saída, Trabalhou Sozinho

3. **Extras Compensatórias**
   - Matrícula, Nome, Função, Situação, Data, Hora Início, Saída Intervalo, Volta Intervalo, Hora Fim, Trabalhou Sozinho

4. **Formulário de Justificativas**
   - Data, Matrícula, Nome, Descrição, Observação

5. **A Pagar**
   - Matrícula, Nome, Função, Linha, Hora Início, Saída Intervalo, Volta Intervalo, Hora Fim, Trabalhou Sozinho

6. **Folga Compensatória**
   - Matrícula, Nome, Função, Horas Extras Disponível, Hora Compensatória Disponível, Data da Folga, Folga Interstício Disponível

7. **Folga Solicitada**
   - Matrícula, Nome, Data, Horas Acumuladas, Horas Utilizadas, Horas Restantes

## 🚀 Tecnologias Utilizadas

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 5.7+
- **Servidor**: Apache (XAMPP)
- **Ferramentas**: phpMyAdmin

## 📁 Estrutura do Projeto

```
employee_management_system/
├── frontend/
│   ├── index.html          # Interface principal
│   └── js/
│       └── api.js          # Integração com APIs
├── backend/
│   ├── config.php          # Configuração do banco
│   ├── funcionarios.php    # API de funcionários
│   ├── cadastro_horas.php  # API de cadastro de horas
│   ├── extras_compensatorias.php # API de extras compensatórias
│   ├── justificativas.php  # API de justificativas
│   ├── a_pagar.php         # API de registros a pagar
│   ├── folga_compensatoria.php # API de folga compensatória
│   ├── folga_solicitada.php # API de folga solicitada
│   ├── test_connection.php # Teste de conexão
│   └── .htaccess          # Configurações Apache
├── database/
│   └── create_database.sql # Script de criação do banco
├── INSTRUCOES_XAMPP.md    # Instruções de instalação
└── README.md              # Este arquivo
```

## ⚙️ Instalação e Configuração

### Pré-requisitos

- XAMPP (Apache + MySQL + PHP)
- Navegador web moderno

### Passo a Passo

1. **Instalar XAMPP**
   - Baixe em: https://www.apachefriends.org/
   - Execute o instalador
   - Inicie Apache e MySQL

2. **Configurar o Projeto**
   ```bash
   # Copie os arquivos para:
   C:\xampp\htdocs\sistema_ponto\
   ```

3. **Criar Banco de Dados**
   - Acesse: http://localhost/phpmyadmin
   - Importe o arquivo: `database/create_database.sql`

4. **Testar Instalação**
   - Acesse: http://localhost/sistema_ponto/backend/test_connection.php
   - Verifique se aparece "Conexão com banco de dados OK!"

5. **Acessar o Sistema**
   - Frontend: http://localhost/sistema_ponto/frontend/index.html

## 🔧 Configuração do Banco de Dados

### Credenciais Padrão (XAMPP)
- **Host**: localhost
- **Usuário**: root
- **Senha**: (vazio)
- **Banco**: sistema_ponto

### Tabelas Criadas
- `funcionarios` - Dados dos funcionários
- `cadastro_horas` - Registros de ponto
- `extras_compensatorias` - Horas extras
- `justificativas` - Justificativas de ausências
- `a_pagar` - Registros a pagar
- `folga_compensatoria` - Folgas compensatórias
- `folga_solicitada` - Solicitações de folga

## 📡 APIs Disponíveis

Todas as APIs seguem o padrão REST e retornam JSON:

### Funcionários
- `GET /backend/funcionarios.php` - Listar funcionários
- `POST /backend/funcionarios.php` - Criar funcionário
- `PUT /backend/funcionarios.php` - Atualizar funcionário
- `DELETE /backend/funcionarios.php` - Deletar funcionário

### Cadastro de Horas
- `GET /backend/cadastro_horas.php` - Listar registros
- `POST /backend/cadastro_horas.php` - Criar registro
- `PUT /backend/cadastro_horas.php` - Atualizar registro
- `DELETE /backend/cadastro_horas.php` - Deletar registro

### Extras Compensatórias
- `GET /backend/extras_compensatorias.php` - Listar extras
- `POST /backend/extras_compensatorias.php` - Criar extra
- `PUT /backend/extras_compensatorias.php` - Atualizar extra
- `DELETE /backend/extras_compensatorias.php` - Deletar extra

### Justificativas
- `GET /backend/justificativas.php` - Listar justificativas
- `POST /backend/justificativas.php` - Criar justificativa
- `PUT /backend/justificativas.php` - Atualizar justificativa
- `DELETE /backend/justificativas.php` - Deletar justificativa

### A Pagar
- `GET /backend/a_pagar.php` - Listar registros a pagar
- `POST /backend/a_pagar.php` - Criar registro
- `PUT /backend/a_pagar.php` - Atualizar registro
- `DELETE /backend/a_pagar.php` - Deletar registro

### Folga Compensatória
- `GET /backend/folga_compensatoria.php` - Listar folgas compensatórias
- `POST /backend/folga_compensatoria.php` - Criar folga
- `PUT /backend/folga_compensatoria.php` - Atualizar folga
- `DELETE /backend/folga_compensatoria.php` - Deletar folga

### Folga Solicitada
- `GET /backend/folga_solicitada.php` - Listar folgas solicitadas
- `POST /backend/folga_solicitada.php` - Criar solicitação
- `PUT /backend/folga_solicitada.php` - Atualizar solicitação
- `DELETE /backend/folga_solicitada.php` - Deletar solicitação

## 🧪 Testes

### Dados de Exemplo
O sistema inclui funcionários de teste:
- João Silva (FUNC001)
- Maria Santos (FUNC002)
- Pedro Oliveira (FUNC003)

### Testando APIs
Use ferramentas como Postman ou curl para testar as APIs:

```bash
# Listar funcionários
curl http://localhost/sistema_ponto/backend/funcionarios.php

# Criar funcionário
curl -X POST http://localhost/sistema_ponto/backend/funcionarios.php \
  -H "Content-Type: application/json" \
  -d '{"nome":"Teste","cpf":"000.000.000-00","matricula":"TEST001","tipo":"Teste","data_admissao":"2024-01-01","situacao":"Ativo"}'
```

## 🔒 Segurança

### Medidas Implementadas
- Validação de dados de entrada
- Sanitização de inputs
- Prepared statements (PDO)
- Headers CORS configurados
- Validação de CPF
- Tratamento de erros

### Recomendações Adicionais
- Alterar senha padrão do MySQL
- Configurar HTTPS em produção
- Implementar autenticação de usuários
- Configurar backup automático

## 🐛 Solução de Problemas

### Erro de Conexão
- Verifique se MySQL está rodando
- Confirme credenciais em `config.php`
- Verifique se banco foi criado

### Erro 404 nas APIs
- Confirme se arquivos estão na pasta correta
- Verifique se Apache está rodando
- Verifique permissões dos arquivos

### Erro de CORS
- Headers já configurados em `config.php`
- Verifique configurações do Apache

## 📞 Suporte

Para dúvidas ou problemas:
1. Verifique logs do Apache: `C:\xampp\apache\logs\error.log`
2. Verifique logs do MySQL: `C:\xampp\mysql\data\`
3. Consulte arquivo `INSTRUCOES_XAMPP.md`

## 📄 Licença

Este projeto foi desenvolvido para uso interno e educacional.

## 👥 Contribuição

Para contribuir com o projeto:
1. Faça um fork do repositório
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Abra um Pull Request

---

**Desenvolvido com ❤️ para gestão eficiente de funcionários e controle de ponto**

