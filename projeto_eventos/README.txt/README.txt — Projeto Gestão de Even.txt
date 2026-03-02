README.txt — Projeto Gestão de Eventos (PHP + MySQL)

1) Sobre o projeto
Este projeto implementa uma plataforma de gestão e divulgação de eventos com:
- área pública para ver eventos, detalhes e pesquisar
- autenticação de utilizadores (registo/login)
- carrinho e checkout (compra/inscrição)
- histórico de compras do utilizador
- painel de administração para gerir eventos, utilizadores, compras/pagamentos e notificações
- suporte multi-idioma (pt/en/es)

Nota sobre o tema:
O enunciado pede um sistema de “eventos” (no exemplo falam de uma banda), e eu implementei a mesma lógica para um
site real de apoio à atividade profissional da minha tia (workshops/retreats/sessões). Tecnicamente continua a ser
gestão de eventos + inscrições (“bilhetes”), cumprindo os requisitos funcionais.

2) Tecnologias
- PHP (com sessões e PDO)
- MySQL / MariaDB
- HTML/CSS + Bootstrap
- Estrutura simples por páginas (public/admin/includes)

3) Estrutura de pastas (resumo)
- /admin/                 Painel de administração (CRUD e gestão)
- /includes/              Config, ligação BD, auth, helpers
- /css/                   Estilos
- /pages/                 Páginas por idioma (pt/en/es)
- ficheiros raiz: login.php, register.php, events.php, event_details.php, cart.php, checkout.php, profile.php, etc.
- /database/ (ou similar) ficheiro .sql para criar/popular a BD (export)

4) Instalação / Setup local

4.1 Requisitos
- Servidor com PHP (ex.: XAMPP, WAMP, MAMP ou LAMP)
- MySQL/MariaDB
- (Opcional) phpMyAdmin para importar a BD

4.2 Criar a base de dados
1) Criar uma base de dados vazia (ex.: projeto_eventos)
2) Importar o ficheiro SQL fornecido no ZIP:
   - abrir phpMyAdmin -> selecionar BD -> Importar -> escolher o .sql -> executar
   OU via terminal:
   - mysql -u <user> -p <nome_da_bd> < caminho/para/o_ficheiro.sql

4.3 Configurar a ligação à BD
Abrir o ficheiro:
- /includes/db.php   (ou o ficheiro equivalente de configuração da ligação)
e atualizar:

- Host: localhost
- Porta: 3307
- nome da db - projecto_eventos
- user -localhost
- password - root

Exemplo (pseudo):
host = localhost
db   = projeto_eventos
user = root
pass = (vazio no XAMPP por default)

4.4 Executar
- Colocar a pasta do projeto dentro do “htdocs” (XAMPP) ou diretoria equivalente
- Aceder no browser:
  http://localhost/<nome_da_pasta_do_projeto>/

5) Credenciais de teste (IMPORTANTE PARA AVALIAÇÃO)
Se o SQL já criar utilizadores, preencher abaixo com as credenciais reais:

Admin (painel /admin):
Email: pausa.massagens@gmail.com
Password: 123456789

Utilizador normal:
Email: por exemplo: maria@gmail.com
Password: 123456789

Se não existirem utilizadores no SQL:
- criar um utilizador via /register.php
- promover a admin (se o projeto usar campo/role na tabela users) ajustando diretamente na BD:
  tabela users -> definir role = 'admin' (ou is_admin = 1, conforme o esquema)

6) Como testar (fluxo recomendado)
6.1 Área pública
1) Abrir a lista de eventos (events.php)
2) Usar pesquisa por:
   - título (campo q)
   - data (campo date)
   - categoria (dropdown)
3) Abrir um evento (event_details.php)

6.2 Conta e compras
1) Registar utilizador / fazer login
2) Adicionar evento ao carrinho
3) Ver carrinho (cart.php)
4) Checkout (checkout.php)
5) Ver histórico de compras (purchases.php / purchase.php)

6.3 Painel Admin
1) Entrar como admin
2) CRUD eventos:
   - criar / editar / apagar eventos
3) Ver/gerir utilizadores
4) Ver compras/pagamentos
5) Notificações (se aplicável)

7) Funcionalidades implementadas (resumo)
- Autenticação: registo, login, logout
- Perfil: editar dados + alterar password
- Eventos:
  - listagem + detalhes
  - pesquisa por título e data
  - filtragem por categoria
- Carrinho:
  - adicionar / remover
- Compras:
  - checkout
  - histórico de compras
- Admin:
  - gestão de eventos (CRUD)
  - gestão de utilizadores
  - gestão de compras/pagamentos
  - notificações
- Multi-idioma (pt/en/es) com páginas dedicadas

8) Observações / Melhorias (pequenos pontos a corrigir)
- Alinhar categorias: valores do filtro devem corresponder aos valores reais guardados na BD (enum/category).
- Desligar display_errors em produção e centralizar num config.
- Rever tabela/colunas do painel admin em “pagamentos” para não repetir/ficar desalinhado.
- Melhorias de segurança recomendadas: confirmações para deletes, validação de uploads e proteção CSRF (se necessário).

9) Contacto / Autoria
Nome: Arnette Hallman
Curso/Contexto: [ web development]
Data: [11-02-2026]

10) INTEGRAÇÃO DOS API´S (estado atual)

O projeto encontra-se tecnicamente preparado para integração com APIs externas
(nomeadamente para validação de pagamentos/processos associados aos eventos).

No entanto, à data da entrega:
- a documentação técnica das APIs externas ainda não foi disponibilizada pelo parceiro
  (atividade profissional real associada ao projeto);
- por esse motivo, a integração final das APIs não se encontra ativa.

A estrutura do projeto já contempla:
- separação clara entre lógica de negócio e pontos de integração;
- possibilidade de adicionar facilmente chamadas a APIs externas (ex.: via cURL / fetch / endpoints dedicados);
- adaptação futura sem necessidade de reestruturação da base de dados ou do fluxo principal.

Assim que a documentação oficial das APIs for fornecida, a integração poderá ser
implementada de forma direta e incremental.

11) Enquadramento Estratégico do Projeto

Este projeto foi desenvolvido com uma dupla finalidade: cumprir os requisitos técnicos propostos no enunciado e, simultaneamente, servir como base para uma futura implementação real.

Embora o enunciado proponha um sistema genérico de gestão de eventos, optei por aplicar a mesma lógica funcional a um contexto real de serviços de bem-estar (massagens, workshops e retiros). Esta decisão permitiu trabalhar os mesmos conceitos técnicos — autenticação, carrinho, checkout, histórico, painel administrativo e gestão de dados — num cenário mais próximo de uma aplicação profissional.

A arquitetura foi pensada com visão de continuidade e integração real:

Separação clara entre camadas (configuração, lógica de negócio e interface);

Implementação de serviços dedicados (CartService, PaymentService, NotificationService);

Estrutura preparada para integração com gateways externos de pagamento;

Suporte para métodos como MB Way e PayPal;

Preparação para confirmação automática de pagamentos através de mecanismos como webhooks (ex.: pagowebhook.php).

Mesmo que algumas integrações externas estejam atualmente em modo simulado ou pendente de documentação oficial, o fluxo de encomenda já foi estruturado de forma compatível com confirmação automática futura via API.

Desta forma, o projeto não representa apenas um exercício académico isolado, mas sim a primeira fase de um sistema com potencial real de implementação, domínio próprio e utilização em ambiente de produção.
