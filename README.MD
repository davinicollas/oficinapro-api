# Backlog — API Laravel de ordens de serviço para oficina

Projeto de portfólio: API REST em Laravel onde o cliente cadastra o carro,
a oficina abre a ordem de serviço (OS), registra diagnóstico, peças e mão
de obra, muda o status e o cliente acompanha pelo login dele.

Stack: Laravel, Sanctum, MySQL, Docker Compose, PHPUnit, Laravel Pint.

## Épico 1 — Base do projeto

- [ ] Criar projeto Laravel novo e repositório no GitHub
- [ ] Docker Compose com PHP + MySQL subindo com um comando
- [ ] .env.example completo e documentado
- [ ] README inicial: o que é o projeto e como rodar

## Épico 2 — Autenticação e perfis

- [ ] Cadastro e login com Sanctum (token)
- [ ] Logout revogando o token
- [ ] Perfis de usuário: cliente e oficina
- [ ] Rotas protegidas: sem token retorna 401
- [ ] Teste automatizado do fluxo de login e do 401

## Épico 3 — Veículos

- [ ] Migration, model e relacionamento usuário → veículos
- [ ] CRUD de veículos do cliente (placa, modelo, ano)
- [ ] Validação com Form Request (placa única por cliente)
- [ ] Cliente só enxerga os próprios veículos (Policy)
- [ ] Testes dos endpoints de veículos

## Épico 4 — Ordens de serviço

- [ ] Migration e model da OS (veículo, descrição do problema, status)
- [ ] Oficina cria OS para um veículo
- [ ] Status da OS: aguardando, em_servico, pronto, entregue
- [ ] Regra: status só avança na ordem, sem pular etapa
- [ ] Cliente lista e acompanha as próprias OS
- [ ] Filtros por status e paginação na listagem
- [ ] Testes da criação e da transição de status

## Épico 5 — Itens da OS (peças e mão de obra)

- [ ] Migration e model de itens (tipo: peça ou serviço, descrição, valor)
- [ ] Oficina adiciona e remove itens da OS
- [ ] Total da OS calculado a partir dos itens
- [ ] Regra: OS entregue não aceita novos itens
- [ ] Testes do cálculo do total e da regra acima

## Épico 6 — Qualidade e publicação

- [ ] Respostas padronizadas com API Resources
- [ ] Seeders com dados de exemplo (1 oficina, 2 clientes, carros e OS)
- [ ] Cobertura de testes nos endpoints principais
- [ ] Código formatado com Laravel Pint
- [ ] README completo: rotas, exemplos de requisição e resposta
- [ ] README também em inglês
- [ ] Publicar repositório e fixar no perfil do GitHub

## Depois do MVP (só se sobrar fôlego)

- [ ] Notificação por e-mail/fila quando a OS ficar pronta
- [ ] Upload de foto do veículo ou do serviço
- [ ] Relatório simples: OS por mês e faturamento
- [ ] Documentação da API com Swagger/OpenAPI

## Critério de pronto do MVP

Épicos 1 a 6 concluídos, projeto rodando com um comando, testes passando
e README explicando como usar. Aí sim entra no currículo como projeto
pessoal em Laravel.
