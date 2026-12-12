# FoodSaver

Plataforma mobile, web e desktop para reduzir o desperdício de alimentos em residências, mercados e restaurantes. Trabalho de conclusão do curso Técnico em Desenvolvimento de Sistemas do COTIL/Unicamp (Projetos Integradores I e II e Desenvolvimento para Dispositivos Móveis, 2025–2026).

## Funcionalidades

- Controle de estoque com alertas de validade
- Lista de compras
- Sugestão de receitas por IA (API do Gemini) a partir dos ingredientes disponíveis
- Gráficos de desperdício, indicação de ONGs para doação e metas com conquistas

## Estrutura

| Pasta | Conteúdo |
| --- | --- |
| `mobile/` | Aplicativo em Flutter (Dart) |
| `web/` | Front-end em HTML, CSS e JavaScript (Bootstrap) |
| `api/` | API em PHP com MySQL (PDO) |

## Como rodar a API

1. Copie `api/conexao_config.example.php` para `api/conexao_config.php` e preencha os dados do seu banco MySQL.
2. Copie `api/ia_config.example.php` para `api/ia_config.php` e cole a sua chave da API do Gemini.
3. Crie as tabelas com os scripts de `api/sql/`.

Os dois arquivos de configuração estão no `.gitignore` e não devem ser enviados ao GitHub.

## Equipe

| Integrante | Funções |
| --- | --- |
| **Pedro Sperandeo Coura** | Gerente de projeto, analista de requisitos, Scrum Master, analista de qualidade e desenvolvedor do aplicativo mobile (Flutter); documentação técnica |
| **Heitor Seiji Aoki** ([@ney-pixel](https://github.com/ney-pixel)) | Desenvolvedor back-end, administrador de banco de dados e arquiteto de sistemas |
| **Gabriel Siqueira Alberto** ([@gabrielsiqueira19](https://github.com/gabrielsiqueira19)) | Desenvolvedor front-end e designer de experiência de uso |

Orientação: Profa. Priscila Keli Lima Pinto Frizzarin (COTIL/Unicamp).

Repositório original da equipe: github.com/ney-pixel/FoodSaverFecitec
