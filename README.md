# 🐘 PHP — Do Console à API (200 Exercícios Práticos)

<div align="center">

```
  ██████╗  ██╗██╗██████╗     ██████╗  ██████╗      █████╗ ██████╗ ██╗
  ██╔══██╗ ██║██║██╔══██╗    ██╔══██╗██╔═══██╗    ██╔══██╗██╔══██╗██║
  ██████╔╝ ██║██║██████╔╝    ██║  ██║██║   ██║    ███████║██████╔╝██║
  ██╔═══╝  ██║██║██╔═══╝     ██║  ██║██║   ██║    ██╔══██║██╔═══╝ ██║
  ██║      ██║██║██║         ██████╔╝╚██████╔╝    ██║  ██║██║     ██║
  ╚═╝      ╚═╝╚═╝╚═╝         ╚═════╝  ╚═════╝     ╚═╝  ╚═╝╚═╝     ╚═╝
```

### *Guia Prático, Didático e Evolutivo de Programação em PHP*

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Exercícios](https://img.shields.io/badge/Exerc%C3%ADcios-200%2F200-brightgreen?style=for-the-badge&logo=codeforces&logoColor=white)](https://github.com/Eduardo00073/php-do-console-a-api)
[![Arquitetura](https://img.shields.io/badge/Arquitetura-CLI%20to%20REST%20API-blueviolet?style=for-the-badge&logo=diagramsdotnet&logoColor=white)](#-mapa-da-jornada-de-aprendizado)
[![License](https://img.shields.io/badge/Licen%C3%A7a-MIT-yellow?style=for-the-badge&logo=open-source-initiative&logoColor=white)](LICENSE)

**Autor:** Prof. Eduardo Junior Alcântara da Silva  
*Desenvolvedor de Software & Docente de Robótica e Programação*

---

</div>

## 📌 Apresentação do Repositório

Este repositório é uma **formação prática intensiva composta por 200 exercícios em PHP**, desenvolvida para proporcionar uma transição fluida do desenvolvimento de scripts via **Linha de Comando (CLI)** até a construção de **APIs RESTful Web completas**.

Sem a necessidade inicial de bancos de dados relacionais complexos, a jornada prioriza a **lógica de programação pura**, **estruturas de dados**, **arquivos e uploads**, **Orientação a Objetos (POO)** e a **arquitetura de microsserviços/APIs**.

> [!NOTE]
> Todos os exercícios são inspirados em situações do dia a dia do autor: projetos de **Robótica Educacional (Scratch, Micro:bit, Arduino)**, **telemetria da motocicleta Yamaha MT-03**, **pesca esportiva**, **sistemas de AVA escolar**, **jogos de digitação (ZType)**, **Minecraft Education** e automação de processos.

---

## 🗺️ Mapa da Jornada de Aprendizado

```mermaid
flowchart TD
    subgraph CONSOLE ["💻 MÓDULOS 01 A 06: FUNDAMENTOS & CLI"]
        M1["Módulo 01: Variáveis & Tipos Primitivos (001-020)"] --> M2["Módulo 02: Condicionais & Lógica (021-040)"]
        M2 --> M3["Módulo 03: Laços de Repetição (041-060)"]
        M3 --> M4["Módulo 04: Arrays & Matrizes (061-080)"]
        M4 --> M5["Módulo 05: Funções & Closures (081-100)"]
        M5 --> M6["Módulo 06: Strings, Regex & Slugs (101-115)"]
    end

    subgraph WEB ["🌐 MÓDULOS 07 A 10: WEB & PERSISTÊNCIA EM DISCO"]
        M6 --> M7["Módulo 07: HTML5 & PHP Web (116-130)"]
        M7 --> M8["Módulo 08: Formulários GET/POST & CSRF (131-145)"]
        M8 --> M9["Módulo 09: Cookies & Sessões HTTP (146-160)"]
        M9 --> M10["Módulo 10: Manipulação de Arquivos & Uploads (161-175)"]
    end

    subgraph OOP_API ["🚀 MÓDULOS 11 E 12: ARQUITETURA POO & API REST"]
        M10 --> M11["Módulo 11: Orientação a Objetos Avançada (176-190)"]
        M11 --> M12["Módulo 12: JSON, Headers & APIs RESTful (191-200)"]
    end

    style CONSOLE fill:#1e1e2f,stroke:#777BB4,stroke-width:2px,color:#fff
    style WEB fill:#162447,stroke:#007bff,stroke-width:2px,color:#fff
    style OOP_API fill:#1b1b2f,stroke:#28a745,stroke-width:2px,color:#fff
```

---

## 🏗️ Arquitetura do Fluxo de Requisição da API (Módulo 12)

```mermaid
sequenceDiagram
    autonumber
    actor Cliente as Cliente (Navegador / cURL / Postman)
    participant Server as Servidor PHP Built-in
    participant Router as Roteador HTTP (REQUEST_METHOD)
    participant Payload as Processador JSON (php://input)
    participant Storage as Persistência (Arquivo JSON)

    Cliente->>Server: Requisição HTTP (GET / POST / DELETE) + Headers (Authorization, Content-Type)
    Server->>Router: Identifica Método (GET, POST, OPTIONS)
    alt Método GET
        Router->>Storage: Lê banco_api.json
        Storage-->>Router: Retorna registros
        Router-->>Cliente: HTTP 200 OK + Payload JSON
    else Método POST
        Router->>Payload: Captura php://input
        Payload->>Storage: Adiciona registro & Salva JSON
        Storage-->>Router: Sucesso
        Router-->>Cliente: HTTP 201 Created + Item Criado
    else Token Inválido / Erro
        Router-->>Cliente: HTTP 401 Unauthorized / HTTP 404 Not Found
    end
```

---

## 🗂️ Visão Geral dos 12 Módulos

| Módulo | Faixa | Foco Principal | Ferramentas & Nativas PHP |
| :--- | :---: | :--- | :--- |
| **01. Variáveis e Tipos** | `001–020` | Fundamentos CLI, tipos de dados, casting, operadores | `var_dump`, `round`, `floor`, `ceil`, `(int)`, `define` |
| **02. Condicionais** | `021–040` | Tomada de decisão, comparações, fluxo | `if/else`, `switch`, `match` (PHP 8), ternário `?:` |
| **03. Laços de Repetição** | `041–060` | Repetição de blocos, iterações, matemática | `for`, `while`, `do-while`, `foreach`, `break`, `continue` |
| **04. Arrays e Listas** | `061–080` | Coleções de dados, dicionários, vetores, matrizes | `array_push`, `array_filter`, `array_map`, `sort`, `arsort` |
| **05. Funções** | `081–100` | Modularização, closures, escopo, recursão | `function`, `fn()=>`, `use()`, `...$args`, `callable` |
| **06. Strings e Manipulação** | `101–115` | Tratamento de texto, regex, sanitização, cifras | `strlen`, `substr`, `explode`, `implode`, `preg_match` |
| **07. HTML e PHP Web** | `116–130` | Renderização dinâmica, componentes, layout | `<?= ?>`, `if/endif`, `foreach/endforeach`, `include` |
| **08. Formulários GET/POST** | `131–145` | Interatividade Web, sanitização, CSRF, inputs | `$_GET`, `$_POST`, `htmlspecialchars`, `filter_var` |
| **09. Cookies e Sessões** | `146–160` | Persistência de estado HTTP, autenticação, carrinho | `setcookie`, `$_COOKIE`, `session_start()`, `$_SESSION` |
| **10. Arquivos e Uploads** | `161–175` | Persistência em disco, uploads, manipulação de arquivos | `file_put_contents`, `file_get_contents`, `$_FILES`, `fputcsv` |
| **11. Orientação a Objetos** | `176–190` | Programação Orientada a Objetos moderna (POO) | `class`, `extends`, `implements`, `trait`, `readonly` |
| **12. JSON e Simulação de API**| `191–200` | Construção de Web APIs RESTful completas | `json_encode`, `json_decode`, `header`, `http_response_code` |

---

## ⚡ Como Executar os Exercícios

> [!IMPORTANT]
> Certifique-se de ter o **PHP 8.0 ou superior** instalado em seu sistema operativo (`php -v`).

### 1. Clonar o Repositório
```bash
git clone https://github.com/Eduardo00073/php-do-console-a-api.git
cd php-do-console-a-api
```

### 2. Executando Exercícios via Terminal CLI (Módulos 01 a 06, 11)
Para rodar qualquer exercício de console, basta passar o caminho do arquivo para o interpretador PHP:

```bash
# Exemplo 1: Hello World do Professor
php modulo-01-variaveis-e-tipos/001_hello_world_professor.php

# Exemplo 2: Orientação a Objetos (Herança)
php modulo-11-orientacao-a-objetos/180_herança_orientada_objetos.php
```

### 3. Executando Exercícios Web e APIs (Módulos 07 a 10, 12)
Para os módulos Web, inicie o servidor interno do PHP na raiz do repositório:

```bash
php -S localhost:8000
```

Abra o seu navegador ou cliente HTTP (Postman/Insomnia/cURL) e acesse:
- **Página Web:** `http://localhost:8000/modulo-07-html-e-php-web/116_intro_web_html_php.php`
- **Formulário POST:** `http://localhost:8000/modulo-08-formularios-get-post/134_cadastro_aluno_ava.php`
- **Endpoint API REST:** `http://localhost:8000/modulo-12-json-e-simulacao-api/200_mini_api_rest_completa.php`

---

## 📑 Índice Completo dos 200 Exercícios

<details>
<summary><b>Módulo 01 — Variáveis e Tipos (001–020) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **001** | [`001_hello_world_professor.php`](file:///modulo-01-variaveis-e-tipos/001_hello_world_professor.php) | Primeiro contato com PHP CLI, comando `echo` e sequências de escape. |
| **002** | [`002_tipos_de_dados_robos.php`](file:///modulo-01-variaveis-e-tipos/002_tipos_de_dados_robos.php) | Tipos primitivos: String, Integer, Float e Boolean. |
| **003** | [`003_operadores_aritmeticos_mt03.php`](file:///modulo-01-variaveis-e-tipos/003_operadores_aritmeticos_mt03.php) | Operadores aritméticos aplicados à telemetria da Yamaha MT-03. |
| **004** | [`004_concatenacao_e_interpolacao.php`](file:///modulo-01-variaveis-e-tipos/004_concatenacao_e_interpolacao.php) | Diferença entre concatenação com ponto (`.`) e interpolação com aspas duplas. |
| **005** | [`005_constantes_e_define.php`](file:///modulo-01-variaveis-e-tipos/005_constantes_e_define.php) | Uso de `define()` e `const` para valores imutáveis. |
| **006** | [`006_casting_e_conversao_tipos.php`](file:///modulo-01-variaveis-e-tipos/006_casting_e_conversao_tipos.php) | Conversão explícita de tipos `(int)`, `(float)`, `(string)`, `(bool)`. |
| **007** | [`007_var_dump_e_debug.php`](file:///modulo-01-variaveis-e-tipos/007_var_dump_e_debug.php) | Depuração de estruturas com `var_dump`, `print_r` e `gettype`. |
| **008** | [`008_escopo_de_variaveis.php`](file:///modulo-01-variaveis-e-tipos/008_escopo_de_variaveis.php) | Entendendo escopo local, global e a superglobal `$GLOBALS`. |
| **009** | [`009_calculadora_combustivel.php`](file:///modulo-01-variaveis-e-tipos/009_calculadora_combustivel.php) | Cálculo de combustível e custo de viagem em rodovia. |
| **010** | [`010_conversao_medidas_pesca.php`](file:///modulo-01-variaveis-e-tipos/010_conversao_medidas_pesca.php) | Conversão de unidades de pesca: metros ↔ pés, libras ↔ kg. |
| **011** | [`011_doses_cafeteira.php`](file:///modulo-01-variaveis-e-tipos/011_doses_cafeteira.php) | Cálculo de doses da cafeteira Genio S Plus com `floor()` e `ceil()`. |
| **012** | [`012_orcamento_acessorios.php`](file:///modulo-01-variaveis-e-tipos/012_orcamento_acessorios.php) | Cálculo composto de orçamento com `number_format`. |
| **013** | [`013_tempo_conversao_pdf.php`](file:///modulo-01-variaveis-e-tipos/013_tempo_conversao_pdf.php) | Estimativa de tempo de execução de scripts de lote. |
| **014** | [`014_contagem_ferramentas.php`](file:///modulo-01-variaveis-e-tipos/014_contagem_ferramentas.php) | Inventário da caixa de ferramentas com operador `+=`. |
| **015** | [`015_custo_pizza_fatia.php`](file:///modulo-01-variaveis-e-tipos/015_custo_pizza_fatia.php) | Divisão de fatias e rateio de custos de pizza. |
| **016** | [`016_score_ztype.php`](file:///modulo-01-variaveis-e-tipos/016_score_ztype.php) | Cálculo de score com multiplicadores e penalidades. |
| **017** | [`017_proporcao_minecraft.php`](file:///modulo-01-variaveis-e-tipos/017_proporcao_minecraft.php) | Razão e proporção de blocos no Minecraft Education. |
| **018** | [`018_conversao_temperatura.php`](file:///modulo-01-variaveis-e-tipos/018_conversao_temperatura.php) | Conversão de leitura de sensor de temperatura Arduino. |
| **019** | [`019_imc_calculadora.php`](file:///modulo-01-variaveis-e-tipos/019_imc_calculadora.php) | Calculadora de Índice de Massa Corporal (IMC) com `pow()`. |
| **020** | [`020_tempo_viagem_buser.php`](file:///modulo-01-variaveis-e-tipos/020_tempo_viagem_buser.php) | Previsão de horário de chegada em viagem interestadual. |

</details>

<details>
<summary><b>Módulo 02 — Condicionais (021–040) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **021** | [`021_troca_oleo_mt03.php`](file:///modulo-02-condicionais/021_troca_oleo_mt03.php) | Verificação de limite de quilometragem com `if/else`. |
| **022** | [`022_aprovacao_aluno_ava.php`](file:///modulo-02-condicionais/022_aprovacao_aluno_ava.php) | Condição composta (`&&`) para nota e frequência escolar. |
| **023** | [`023_sensor_temperatura_microbit.php`](file:///modulo-02-condicionais/023_sensor_temperatura_microbit.php) | Múltiplas faixas de temperatura com `if/elseif/else`. |
| **024** | [`024_nivel_acesso_sistema.php`](file:///modulo-02-condicionais/024_nivel_acesso_sistema.php) | Controle de acesso por perfil usando `in_array()`. |
| **025** | [`025_classificacao_obi.php`](file:///modulo-02-condicionais/025_classificacao_obi.php) | Faixas de medalha em simulado de informática. |
| **026** | [`026_menu_ava_switch.php`](file:///modulo-02-condicionais/026_menu_ava_switch.php) | Menu de opções navegável usando `switch/case/break`. |
| **027** | [`027_match_expression_desconto.php`](file:///modulo-02-condicionais/027_match_expression_desconto.php) | Uso da expressão `match` (PHP 8+) com verificação estrita. |
| **028** | [`028_verificacao_idade_gta.php`](file:///modulo-02-condicionais/028_verificacao_idade_gta.php) | Cálculo exato de idade com função `date()`. |
| **029** | [`029_nivel_ensino.php`](file:///modulo-02-condicionais/029_nivel_ensino.php) | Classificação de nível escolar (Fundamental I, II e Médio). |
| **030** | [`030_validador_senha.php`](file:///modulo-02-condicionais/030_validador_senha.php) | Validador de requisitos de senha usando `preg_match`. |
| **031** | [`031_semaforo_simulador.php`](file:///modulo-02-condicionais/031_semaforo_simulador.php) | Máquina de estados simples para semáforo Arduino. |
| **032** | [`032_classificacao_nota.php`](file:///modulo-02-condicionais/032_classificacao_nota.php) | Conversão de nota numérica para conceitos (A, B, C, D, E). |
| **033** | [`033_dia_semana_escala.php`](file:///modulo-02-condicionais/033_dia_semana_escala.php) | Checagem de dia útil vs fim de semana com `date("N")`. |
| **034** | [`034_ano_bissexto.php`](file:///modulo-02-condicionais/034_ano_bissexto.php) | Regra completa de divisibilidade para ano bissexto. |
| **035** | [`035_classificador_triangulo.php`](file:///modulo-02-condicionais/035_classificador_triangulo.php) | Validação de existência e tipo de triângulo. |
| **036** | [`036_desconto_progressivo.php`](file:///modulo-02-condicionais/036_desconto_progressivo.php) | Cálculo de desconto baseado em faixas de valor. |
| **037** | [`037_classificacao_imc.php`](file:///modulo-02-condicionais/037_classificacao_imc.php) | Tabela completa de faixas de IMC segundo a OMS. |
| **038** | [`038_login_validador.php`](file:///modulo-02-condicionais/038_login_validador.php) | Autenticação estrita (`===`) no terminal CLI. |
| **039** | [`039_detector_estacao.php`](file:///modulo-02-condicionais/039_detector_estacao.php) | Identificação de estação do ano no Hemisfério Sul. |
| **040** | [`040_par_impar_positivo_negativo.php`](file:///modulo-02-condicionais/040_par_impar_positivo_negativo.php) | Análise matemática completa de um número inteiro. |

</details>

<details>
<summary><b>Módulo 03 — Laços de Repetição (041–060) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **041** | [`041_contagem_regressiva_scratch.php`](file:///modulo-03-lacos-de-repeticao/041_contagem_regressiva_scratch.php) | Loop `for` decrescente para contagem de lançamento. |
| **042** | [`042_gerando_avaliacoes.php`](file:///modulo-03-lacos-de-repeticao/042_gerando_avaliacoes.php) | Loop `for` para geração em lote de documentos. |
| **043** | [`043_esvaziando_copo_termico.php`](file:///modulo-03-lacos-de-repeticao/043_esvaziando_copo_termico.php) | Decremento contínuo com laço `while`. |
| **044** | [`044_arremessos_pesca_dowhile.php`](file:///modulo-03-lacos-de-repeticao/044_arremessos_pesca_dowhile.php) | Execução garantida de pelo menos 1 tentativa com `do-while`. |
| **045** | [`045_pinos_arduino.php`](file:///modulo-03-lacos-de-repeticao/045_pinos_arduino.php) | Loop `for` com incremento de 2 em 2 (passos customizados). |
| **046** | [`046_cronograma_foreach.php`](file:///modulo-03-lacos-de-repeticao/046_cronograma_foreach.php) | Iteração completa em array associativo usando `foreach`. |
| **047** | [`047_cuidados_pessoais_timer.php`](file:///modulo-03-lacos-de-repeticao/047_cuidados_pessoais_timer.php) | Simulação de temporizador por etapas. |
| **048** | [`048_coordenadas_minecraft.php`](file:///modulo-03-lacos-de-repeticao/048_coordenadas_minecraft.php) | Loops aninhados para renderização de matriz visual. |
| **049** | [`049_consumo_abracadeiras.php`](file:///modulo-03-lacos-de-repeticao/049_consumo_abracadeiras.php) | Controle de estoque com interrupção precoce `break`. |
| **050** | [`050_teste_mouse_cliques.php`](file:///modulo-03-lacos-de-repeticao/050_teste_mouse_cliques.php) | Teste automatizado de repetição de sinal. |
| **051** | [`051_tabuada_completa.php`](file:///modulo-03-lacos-de-repeticao/051_tabuada_completa.php) | Tabuada de multiplicação de um número (1 a 10). |
| **052** | [`052_somatorio_1_a_n.php`](file:///modulo-03-lacos-de-repeticao/052_somatorio_1_a_n.php) | Acumulador de soma e verificação pela Teoria de Gauss. |
| **053** | [`053_fibonacci.php`](file:///modulo-03-lacos-de-repeticao/053_fibonacci.php) | Gerador dos N primeiros números da Sequência de Fibonacci. |
| **054** | [`054_adivinhacao_numero.php`](file:///modulo-03-lacos-de-repeticao/054_adivinhacao_numero.php) | Minigame interativo com limite de tentativas. |
| **055** | [`055_piramide_asteriscos.php`](file:///modulo-03-lacos-de-repeticao/055_piramide_asteriscos.php) | Gerador de padrões visuais com `str_repeat`. |
| **056** | [`056_fatorial.php`](file:///modulo-03-lacos-de-repeticao/056_fatorial.php) | Cálculo iterativo do fatorial de um número. |
| **057** | [`057_conjecture_collatz.php`](file:///modulo-03-lacos-de-repeticao/057_conjecture_collatz.php) | Algoritmo da Conjectura de Collatz (3n + 1). |
| **058** | [`058_verificador_primo.php`](file:///modulo-03-lacos-de-repeticao/058_verificador_primo.php) | Teste de primalidade otimizado até a raiz quadrada `sqrt()`. |
| **059** | [`059_inverter_numero.php`](file:///modulo-03-lacos-de-repeticao/059_inverter_numero.php) | Inversão aritmética de dígitos usando operador `%` e `intdiv`. |
| **060** | [`060_relogio_digital.php`](file:///modulo-03-lacos-de-repeticao/060_relogio_digital.php) | Simulador de horas e minutos com `str_pad`. |

</details>

<details>
<summary><b>Módulo 04 — Arrays e Listas (061–080) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **061** | [`061_lista_pedido_lanche.php`](file:///modulo-04-arrays-e-listas/061_lista_pedido_lanche.php) | Arrays indexados simples e função `count()`. |
| **062** | [`062_alunos_robotica.php`](file:///modulo-04-arrays-e-listas/062_alunos_robotica.php) | Manipulação de pontas: `array_push`, `pop`, `shift`, `unshift`. |
| **063** | [`063_equipamentos_setup.php`](file:///modulo-04-arrays-e-listas/063_equipamentos_setup.php) | Busca de itens com `in_array()` e `array_search()`. |
| **064** | [`064_historico_manutencao_moto.php`](file:///modulo-04-arrays-e-listas/064_historico_manutencao_moto.php) | Array associativo com chaves de datas e função `end()`. |
| **065** | [`065_motores_microbit.php`](file:///modulo-04-arrays-e-listas/065_motores_microbit.php) | Mapeamento de pinos e PWM em array multidimensional. |
| **066** | [`066_ordenacao_notas_obi.php`](file:///modulo-04-arrays-e-listas/066_ordenacao_notas_obi.php) | Ordenação preservando chaves com `arsort()`. |
| **067** | [`067_mesclar_turmas.php`](file:///modulo-04-arrays-e-listas/067_mesclar_turmas.php) | Junção e remoção de duplicatas com `array_merge` e `array_unique`. |
| **068** | [`068_filtrar_modulos.php`](file:///modulo-04-arrays-e-listas/068_filtrar_modulos.php) | Filtragem de dados com `array_filter()` e arrow function. |
| **069** | [`069_transformar_array_map.php`](file:///modulo-04-arrays-e-listas/069_transformar_array_map.php) | Transformação de elementos em massa com `array_map()`. |
| **070** | [`070_sorteio_ferramenta.php`](file:///modulo-04-arrays-e-listas/070_sorteio_ferramenta.php) | Sorteio aleatório com `array_rand()` e `shuffle()`. |
| **071** | [`071_pilha_lifo.php`](file:///modulo-04-arrays-e-listas/071_pilha_lifo.php) | Implementação de Pilha (Last In, First Out). |
| **072** | [`072_fila_fifo.php`](file:///modulo-04-arrays-e-listas/072_fila_fifo.php) | Implementação de Fila (First In, First Out). |
| **073** | [`073_matriz_bidimensional.php`](file:///modulo-04-arrays-e-listas/073_matriz_bidimensional.php) | Matriz 2D de notas com médias, máximo e mínimo. |
| **074** | [`074_contador_frequencia.php`](file:///modulo-04-arrays-e-listas/074_contador_frequencia.php) | Contagem estatística com `array_count_values()`. |
| **075** | [`075_valores_unicos.php`](file:///modulo-04-arrays-e-listas/075_valores_unicos.php) | Limpeza e reindexação de array com `array_values()`. |
| **076** | [`076_buscar_substituir_array.php`](file:///modulo-04-arrays-e-listas/076_buscar_substituir_array.php) | Busca e substituição direcionada de itens. |
| **077** | [`077_paginacao_array_chunk.php`](file:///modulo-04-arrays-e-listas/077_paginacao_array_chunk.php) | Paginação simples de arrays grandes usando `array_chunk()`. |
| **078** | [`078_ficha_aluno_associativo.php`](file:///modulo-04-arrays-e-listas/078_ficha_aluno_associativo.php) | Estrutura complexa de ficha de cadastro. |
| **079** | [`079_intersecao_arrays.php`](file:///modulo-04-arrays-e-listas/079_intersecao_arrays.php) | Operações de conjuntos: `array_intersect()` e `array_diff()`. |
| **080** | [`080_carrinho_compras.php`](file:///modulo-04-arrays-e-listas/080_carrinho_compras.php) | Carrinho de compras com totais usando `array_column()`. |

</details>

<details>
<summary><b>Módulo 05 — Funções (081–100) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **081** | [`081_saudacao_vo_adelaide.php`](file:///modulo-05-funcoes/081_saudacao_vo_adelaide.php) | Declaração de função básica, parâmetros e valor padrão. |
| **082** | [`082_gerador_certificado.php`](file:///modulo-05-funcoes/082_gerador_certificado.php) | Função geradora de certificado formatado. |
| **083** | [`083_adc_arduino.php`](file:///modulo-05-funcoes/083_adc_arduino.php) | Conversor de sinal analógico 10-bits para Volts. |
| **084** | [`084_precisao_ztype.php`](file:///modulo-05-funcoes/084_precisao_ztype.php) | Estatísticas de digitação retornando array associativo. |
| **085** | [`085_slug_url.php`](file:///modulo-05-funcoes/085_slug_url.php) | Função geradora de slug limpo para URLs. |
| **086** | [`086_timer_clareador.php`](file:///modulo-05-funcoes/086_timer_clareador.php) | Função com múltiplos retornos condicionais. |
| **087** | [`087_limpeza_texto_ia.php`](file:///modulo-05-funcoes/087_limpeza_texto_ia.php) | Pipeline de limpeza de saídas de texto de IA. |
| **088** | [`088_distancia_3d_minecraft.php`](file:///modulo-05-funcoes/088_distancia_3d_minecraft.php) | Cálculo de distância 3D com desempacotamento `...`. |
| **089** | [`089_plantao_esposa.php`](file:///modulo-05-funcoes/089_plantao_esposa.php) | Verificação de horário de plantão noturno (12x36). |
| **090** | [`090_relatorio_ava.php`](file:///modulo-05-funcoes/090_relatorio_ava.php) | Função de métricas de engajamento para relatórios. |
| **091** | [`091_fatorial_recursivo.php`](file:///modulo-05-funcoes/091_fatorial_recursivo.php) | Função recursiva com caso base. |
| **092** | [`092_parametros_default.php`](file:///modulo-05-funcoes/092_parametros_default.php) | Configuração de robô com múltiplos parâmetros opcionais. |
| **093** | [`093_argumentos_variaveis.php`](file:///modulo-05-funcoes/093_argumentos_variaveis.php) | Variadic function aceitando quantidade ilimitada de notas. |
| **094** | [`094_arrow_functions.php`](file:///modulo-05-funcoes/094_arrow_functions.php) | Uso de Arrow Functions `fn() =>` em expressões simples. |
| **095** | [`095_callback_functions.php`](file:///modulo-05-funcoes/095_callback_functions.php) | Passagem de tipo `callable` como argumento. |
| **096** | [`096_closures.php`](file:///modulo-05-funcoes/096_closures.php) | Captura de variáveis do escopo pai com `use()`. |
| **097** | [`097_funcao_retorna_funcao.php`](file:///modulo-05-funcoes/097_funcao_retorna_funcao.php) | Padrão Higher-Order Function / Factory. |
| **098** | [`098_formatador_data.php`](file:///modulo-05-funcoes/098_formatador_data.php) | Conversão de datas ISO para extenso em português. |
| **099** | [`099_formatador_moeda.php`](file:///modulo-05-funcoes/099_formatador_moeda.php) | Formatação de moeda BRL/USD e conversão de câmbio. |
| **100** | [`100_gerador_senhas.php`](file:///modulo-05-funcoes/100_gerador_senhas.php) | Gerador aleatório configurável de senhas fortes. |

</details>

<details>
<summary><b>Módulo 06 — Strings e Manipulação (101–115) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **101** | [`101_strlen_validacao.php`](file:///modulo-06-strings-e-manipulacao/101_strlen_validacao.php) | Validação multibyte com `mb_strlen()`. |
| **102** | [`102_substr_extracoes.php`](file:///modulo-06-strings-e-manipulacao/102_substr_extracoes.php) | Recorte de caracteres e identificação de extensão de arquivo. |
| **103** | [`103_explode_implode.php`](file:///modulo-06-strings-e-manipulacao/103_explode_implode.php) | Divisão de CSV e montagem de tags formatadas. |
| **104** | [`104_busca_strpos.php`](file:///modulo-06-strings-e-manipulacao/104_busca_strpos.php) | Funções `strpos()`, `str_contains()`, `str_starts_with()`. |
| **105** | [`105_str_replace.php`](file:///modulo-06-strings-e-manipulacao/105_str_replace.php) | Substituição por lista de termos em templates. |
| **106** | [`106_regex_basico.php`](file:///modulo-06-strings-e-manipulacao/106_regex_basico.php) | Extração de dígitos e padrões com `preg_match_all()`. |
| **107** | [`107_validacao_email_regex.php`](file:///modulo-06-strings-e-manipulacao/107_validacao_email_regex.php) | Comparação entre `filter_var` e Regex para e-mails. |
| **108** | [`108_formatacao_cpf.php`](file:///modulo-06-strings-e-manipulacao/108_formatacao_cpf.php) | Sanitização de dígitos e aplicação de máscara de CPF. |
| **109** | [`109_formatacao_telefone.php`](file:///modulo-06-strings-e-manipulacao/109_formatacao_telefone.php) | Formatação inteligente para telefone fixo e celular (9 dígitos). |
| **110** | [`110_sanitizacao_texto.php`](file:///modulo-06-strings-e-manipulacao/110_sanitizacao_texto.php) | Prevenção de XSS com `htmlspecialchars` e `strip_tags`. |
| **111** | [`111_slug_avancado.php`](file:///modulo-06-strings-e-manipulacao/111_slug_avancado.php) | Transliteração completa de caracteres acentuados. |
| **112** | [`112_cifra_cesar.php`](file:///modulo-06-strings-e-manipulacao/112_cifra_cesar.php) | Criptografia por deslocamento usando `ord()` e `chr()`. |
| **113** | [`113_contador_palavras.php`](file:///modulo-06-strings-e-manipulacao/113_contador_palavras.php) | Análise estatística de texto, frases e palavras frequentes. |
| **114** | [`114_palindromo.php`](file:///modulo-06-strings-e-manipulacao/114_palindromo.php) | Testador de palíndromos ignoring pontuação e espaços. |
| **115** | [`115_compressao_string.php`](file:///modulo-06-strings-e-manipulacao/115_compressao_string.php) | Algoritmo de compressão de texto Run-Length Encoding (RLE). |

</details>

<details>
<summary><b>Módulo 07 — HTML e PHP Web (116–130) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **116** | [`116_intro_web_html_php.php`](file:///modulo-07-html-e-php-web/116_intro_web_html_php.php) | Estrutura HTML5 com bloco PHP renderizado no servidor. |
| **117** | [`117_sintaxe_curta_echo.php`](file:///modulo-07-html-e-php-web/117_sintaxe_curta_echo.php) | Intercalação limpa de variáveis com tag `<?= ?>`. |
| **118** | [`118_estruturas_alternativas_html.php`](file:///modulo-07-html-e-php-web/118_estruturas_alternativas_html.php) | Uso de `if/endif` e `foreach/endforeach` em templates. |
| **119** | [`119_tabela_dinamica_produtos.php`](file:///modulo-07-html-e-php-web/119_tabela_dinamica_produtos.php) | Renderização de tabela HTML zebrada com dados de array. |
| **120** | [`120_cards_grid_dinamico.php`](file:///modulo-07-html-e-php-web/120_cards_grid_dinamico.php) | Layout em grid com Flexbox e cartões dinâmicos. |
| **121** | [`121_include_componentes.php`](file:///modulo-07-html-e-php-web/121_include_componentes.php) | Modularização de layout com `include`. |
| **122** | [`122_require_versus_include.php`](file:///modulo-07-html-e-php-web/122_require_versus_include.php) | Diferença de erros entre `require_once` e `include`. |
| **123** | [`123_menu_navegacao_ativo.php`](file:///modulo-07-html-e-php-web/123_menu_navegacao_ativo.php) | Destaque dinâmico de link ativo em menu de navegação. |
| **124** | [`124_mensagens_alerta_flash.php`](file:///modulo-07-html-e-php-web/124_mensagens_alerta_flash.php) | Caixas de notificação estilizadas por tipo de alerta. |
| **125** | [`125_pagination_html_controls.php`](file:///modulo-07-html-e-php-web/125_pagination_html_controls.php) | Componentes de controle de paginação numerada. |
| **126** | [`126_gerador_dashboard_widgets.php`](file:///modulo-07-html-e-php-web/126_gerador_dashboard_widgets.php) | Painel Dashboard com cartões de indicadores (KPIs). |
| **127** | [`127_selecao_options_dinamica.php`](file:///modulo-07-html-e-php-web/127_selecao_options_dinamica.php) | Preenchimento de `<select>` marcando item `selected`. |
| **128** | [`128_timeline_eventos_html.php`](file:///modulo-07-html-e-php-web/128_timeline_eventos_html.php) | Linha do tempo visual em CSS com dados do PHP. |
| **129** | [`129_badget_status_formatter.php`](file:///modulo-07-html-e-php-web/129_badget_status_formatter.php) | Função helper para renderização de badges coloridos. |
| **130** | [`130_galeria_imagens_grid.php`](file:///modulo-07-html-e-php-web/130_galeria_imagens_grid.php) | Galeria de fotos de projetos com CSS Grid. |

</details>

<details>
<summary><b>Módulo 08 — Formulários GET/POST (131–145) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **131** | [`131_formulario_get_pesca.php`](file:///modulo-08-formularios-get-post/131_formulario_get_pesca.php) | Formulario GET simples lendo parâmetros da URL. |
| **132** | [`132_formulario_post_seguranca.php`](file:///modulo-08-formularios-get-post/132_formulario_post_seguranca.php) | Formulário POST para dados sigilosos e `htmlspecialchars`. |
| **133** | [`133_calculadora_autonomia_form.php`](file:///modulo-08-formularios-get-post/133_calculadora_autonomia_form.php) | Calculadora interativa via submissão de formulário. |
| **134** | [`134_cadastro_aluno_ava.php`](file:///modulo-08-formularios-get-post/134_cadastro_aluno_ava.php) | Validação completa de formulário e exibição de erros. |
| **135** | [`135_pesquisa_multiplos_filtros.php`](file:///modulo-08-formularios-get-post/135_pesquisa_multiplos_filtros.php) | Pesquisa com múltiplos filtros mantendo estado no GET. |
| **136** | [`136_checkboxes_interesses.php`](file:///modulo-08-formularios-get-post/136_checkboxes_interesses.php) | Processamento de conjunto de checkboxes `name="interesses[]"`. |
| **137** | [`137_radio_buttons_avaliaçao.php`](file:///modulo-08-formularios-get-post/137_radio_buttons_avaliaçao.php) | Captura de opção única via botões de rádio. |
| **138** | [`138_textarea_limite_caracteres.php`](file:///modulo-08-formularios-get-post/138_textarea_limite_caracteres.php) | Leitura de texto multilinha com `nl2br()`. |
| **139** | [`139_calculadora_score_ztype_web.php`](file:///modulo-08-formularios-get-post/139_calculadora_score_ztype_web.php) | Calculadora web de score com feedback imediato. |
| **140** | [`140_validacao_confirmacao_senha.php`](file:///modulo-08-formularios-get-post/140_validacao_confirmacao_senha.php) | Checagem de igualdade de senha e confirmação. |
| **141** | [`141_multiplos_botoes_submit.php`](file:///modulo-08-formularios-get-post/141_multiplos_botoes_submit.php) | Identificação da ação acionada por múltiplos submissores. |
| **142** | [`142_mascara_data_input.php`](file:///modulo-08-formularios-get-post/142_mascara_data_input.php) | Conversão de campo `<input type="date">` para padrão BR. |
| **143** | [`143_orcamento_ferramentas_form.php`](file:///modulo-08-formularios-get-post/143_orcamento_ferramentas_form.php) | Cálculo dinâmico de orçamento por quantidades. |
| **144** | [`144_limpar_formulario_reset.php`](file:///modulo-08-formularios-get-post/144_limpar_formulario_reset.php) | Preservação de valores digitados nos inputs. |
| **145** | [`145_token_csrf_simulado.php`](file:///modulo-08-formularios-get-post/145_token_csrf_simulado.php) | Proteção anti-CSRF com validação de token em sessão. |

</details>

<details>
<summary><b>Módulo 09 — Cookies e Sessões (146–160) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **146** | [`146_criando_cookies_tema.php`](file:///modulo-09-cookies-e-sessoes/146_criando_cookies_tema.php) | Salvando preferências no cliente com `setcookie()`. |
| **147** | [`147_lendo_cookies_tema.php`](file:///modulo-09-cookies-e-sessoes/147_lendo_cookies_tema.php) | Aplicação dinâmica de CSS baseada na superglobal `$_COOKIE`. |
| **148** | [`148_excluindo_cookies.php`](file:///modulo-09-cookies-e-sessoes/148_excluindo_cookies.php) | Deleção de cookies definindo data no passado. |
| **149** | [`149_iniciando_sessoes.php`](file:///modulo-09-cookies-e-sessoes/149_iniciando_sessoes.php) | Inicialização de sessão no servidor com `session_start()`. |
| **150** | [`150_verificando_sessao.php`](file:///modulo-09-cookies-e-sessoes/150_verificando_sessao.php) | Proteção de rotas e verificação de login ativo. |
| **151** | [`151_encerrando_sessao.php`](file:///modulo-09-cookies-e-sessoes/151_encerrando_sessao.php) | Encerramento de sessão com `session_unset()` e `session_destroy()`. |
| **152** | [`152_carrinho_compras_sessao.php`](file:///modulo-09-cookies-e-sessoes/152_carrinho_compras_sessao.php) | Gerenciamento de carrinho de compras via sessão. |
| **153** | [`153_contador_visitas_cookie.php`](file:///modulo-09-cookies-e-sessoes/153_contador_visitas_cookie.php) | Contador individual de visitas persistido por cookie. |
| **154** | [`154_historico_busca_sessao.php`](file:///modulo-09-cookies-e-sessoes/154_historico_busca_sessao.php) | Armazenamento de termos de busca recentes na sessão. |
| **155** | [`155_timeout_sessao_inatividade.php`](file:///modulo-09-cookies-e-sessoes/155_timeout_sessao_inatividade.php) | Expiração automática de sessão por tempo de inatividade. |
| **156** | [`156_mensagens_flash_sessao.php`](file:///modulo-09-cookies-e-sessoes/156_mensagens_flash_sessao.php) | Mensagens notificatórias de exibição única (Flash Messages). |
| **157** | [`157_preferencias_idioma_cookie.php`](file:///modulo-09-cookies-e-sessoes/157_preferencias_idioma_cookie.php) | Alternância de idiomas da interface com suporte a cookie. |
| **158** | [`158_regravacao_sessao_id.php`](file:///modulo-09-cookies-e-sessoes/158_regravacao_sessao_id.php) | Prevenção de hijacking com `session_regenerate_id()`. |
| **159** | [`159_lembrar_me_login_cookie.php`](file:///modulo-09-cookies-e-sessoes/159_lembrar_me_login_cookie.php) | Implementação de checkbox "Lembrar meu usuário". |
| **160** | [`160_sessao_multietapas_wizard.php`](file:///modulo-09-cookies-e-sessoes/160_sessao_multietapas_wizard.php) | Formulário em passos (Wizard) acumulando dados na sessão. |

</details>

<details>
<summary><b>Módulo 10 — Arquivos e Uploads (161–175) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **161** | [`161_escrevendo_arquivo_txt.php`](file:///modulo-10-arquivos-e-uploads/161_escrevendo_arquivo_txt.php) | Gravação de registros em TXT com `FILE_APPEND`. |
| **162** | [`162_lendo_arquivo_txt.php`](file:///modulo-10-arquivos-e-uploads/162_lendo_arquivo_txt.php) | Leitura de arquivo TXT linha por linha com `file()`. |
| **163** | [`163_form_upload_simples.php`](file:///modulo-10-arquivos-e-uploads/163_form_upload_simples.php) | Formulário preparado para envio de arquivos. |
| **164** | [`164_processando_upload.php`](file:///modulo-10-arquivos-e-uploads/164_processando_upload.php) | Validação de extensão, tamanho e salvamento seguro via `$_FILES`. |
| **165** | [`165_upload_multiplo_lote.php`](file:///modulo-10-arquivos-e-uploads/165_upload_multiplo_lote.php) | Upload simultâneo de múltiplos arquivos em lote. |
| **166** | [`166_gerador_e_leitor_csv.php`](file:///modulo-10-arquivos-e-uploads/166_gerador_e_leitor_csv.php) | Escrita e leitura de dados tabulares em formato CSV. |
| **167** | [`167_leitura_arquivo_json.php`](file:///modulo-10-arquivos-e-uploads/167_leitura_arquivo_json.php) | Persistência de configurações estruturadas em arquivo JSON. |
| **168** | [`168_diretorio_listar_arquivos.php`](file:///modulo-10-arquivos-e-uploads/168_diretorio_listar_arquivos.php) | Listagem e inspeção de pasta do servidor com `scandir()`. |
| **169** | [`169_excluindo_arquivos_unlink.php`](file:///modulo-10-arquivos-e-uploads/169_excluindo_arquivos_unlink.php) | Remoção segura de arquivos do disco com `unlink()`. |
| **170** | [`170_download_forçado_headers.php`](file:///modulo-10-arquivos-e-uploads/170_download_forçado_headers.php) | Forçando download direto via cabeçalhos HTTP. |
| **171** | [`171_contador_acessos_txt.php`](file:///modulo-10-arquivos-e-uploads/171_contador_acessos_txt.php) | Contador global de visitas persistido em arquivo de texto. |
| **172** | [`172_log_erros_customizado.php`](file:///modulo-10-arquivos-e-uploads/172_log_erros_customizado.php) | Sistema customizado de logs de erro em formato `.log`. |
| **173** | [`173_copiar_e_renomear_arquivos.php`](file:///modulo-10-arquivos-e-uploads/173_copiar_e_renomear_arquivos.php) | Operações do sistema de arquivos: `copy()` e `rename()`. |
| **174** | [`174_tamanho_e_permissoes.php`](file:///modulo-10-arquivos-e-uploads/174_tamanho_e_permissoes.php) | Verificação de permissões de leitura/escrita e tamanho. |
| **175** | [`175_gerador_backup_zip.php`](file:///modulo-10-arquivos-e-uploads/175_gerador_backup_zip.php) | Criação automatizada de pacotes compactados ZIP. |

</details>

<details>
<summary><b>Módulo 11 — Orientação a Objetos (176–190) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **176** | [`176_classes_e_objetos_basico.php`](file:///modulo-11-orientacao-a-objetos/176_classes_e_objetos_basico.php) | Definição de classe, propriedades públicas e instanciação. |
| **177** | [`177_metodos_e_palavra_this.php`](file:///modulo-11-orientacao-a-objetos/177_metodos_e_palavra_this.php) | Declaração de métodos de classe e acesso com `$this`. |
| **178** | [`178_construtores_e_destrutores.php`](file:///modulo-11-orientacao-a-objetos/178_construtores_e_destrutores.php) | Gerenciamento do ciclo de vida com `__construct` e `__destruct`. |
| **179** | [`179_encapsulamento_getters_setters.php`](file:///modulo-11-orientacao-a-objetos/179_encapsulamento_getters_setters.php) | Atributos privados e métodos de leitura/escrita. |
| **180** | [`180_herança_orientada_objetos.php`](file:///modulo-11-orientacao-a-objetos/180_herança_orientada_objetos.php) | Herança de classes usando a palavra-chave `extends`. |
| **181** | [`181_polimorfismo_sobrescrita.php`](file:///modulo-11-orientacao-a-objetos/181_polimorfismo_sobrescrita.php) | Sobrescrita de métodos e comportamento polimórfico. |
| **182** | [`182_metodos_e_atributos_estaticos.php`](file:///modulo-11-orientacao-a-objetos/182_metodos_e_atributos_estaticos.php) | Membros estáticos acessados via operador `::`. |
| **183** | [`183_interfaces_contratos.php`](file:///modulo-11-orientacao-a-objetos/183_interfaces_contratos.php) | Definição e implementação de contratos com `interface`. |
| **184** | [`184_classes_abstratas.php`](file:///modulo-11-orientacao-a-objetos/184_classes_abstratas.php) | Classes moldes imutáveis usando `abstract class`. |
| **185** | [`185_traits_reuso_horizontal.php`](file:///modulo-11-orientacao-a-objetos/185_traits_reuso_horizontal.php) | Reutilização de métodos horizontais usando `trait`. |
| **186** | [`186_metodos_magicos_tostring.php`](file:///modulo-11-orientacao-a-objetos/186_metodos_magicos_tostring.php) | Conversão automática de objeto em texto com `__toString()`. |
| **187** | [`187_tratamento_excecoes_try_catch.php`](file:///modulo-11-orientacao-a-objetos/187_tratamento_excecoes_try_catch.php) | Lançamento e captura de erros com `try/catch/throw`. |
| **188** | [`188_namespaces_organizacao.php`](file:///modulo-11-orientacao-a-objetos/188_namespaces_organizacao.php) | Evitando colisões de nomes usando `namespace`. |
| **189** | [`189_type_hinting_strict_types.php`](file:///modulo-11-orientacao-a-objetos/189_type_hinting_strict_types.php) | Tipagem estrita com `declare(strict_types=1);`. |
| **190** | [`190_padrao_dto_readonly.php`](file:///modulo-11-orientacao-a-objetos/190_padrao_dto_readonly.php) | Data Transfer Object com propriedades `readonly` imutáveis. |

</details>

<details>
<summary><b>Módulo 12 — JSON e Simulação de API (191–200) [Clique para expandir]</b></summary>

| ID | Arquivo | Descrição & Conceitos |
| :-: | :--- | :--- |
| **191** | [`191_json_encode_basico.php`](file:///modulo-12-json-e-simulacao-api/191_json_encode_basico.php) | Serialização de arrays em JSON formatado com `JSON_PRETTY_PRINT`. |
| **192** | [`192_json_decode_array.php`](file:///modulo-12-json-e-simulacao-api/192_json_decode_array.php) | Desserialização de strings JSON em arrays PHP. |
| **193** | [`193_endpoint_json_header.php`](file:///modulo-12-json-e-simulacao-api/193_endpoint_json_header.php) | Envio de resposta com cabeçalho `Content-Type: application/json`. |
| **194** | [`194_api_simulada_alunos_get.php`](file:///modulo-12-json-e-simulacao-api/194_api_simulada_alunos_get.php) | Endpoint REST GET com filtro por parâmetros de query string. |
| **195** | [`195_api_post_receber_json.php`](file:///modulo-12-json-e-simulacao-api/195_api_post_receber_json.php) | Leitura de payload JSON do corpo da requisição via `php://input`. |
| **196** | [`196_api_status_http_codes.php`](file:///modulo-12-json-e-simulacao-api/196_api_status_http_codes.php) | Envio de respostas com códigos HTTP apropriados (`200`, `404`, `500`). |
| **197** | [`197_simulacao_crud_memoria.php`](file:///modulo-12-json-e-simulacao-api/197_simulacao_crud_memoria.php) | Roteamento dinâmico baseado no método HTTP (`$_SERVER['REQUEST_METHOD']`). |
| **198** | [`198_api_autenticacao_bearer_token.php`](file:///modulo-12-json-e-simulacao-api/198_api_autenticacao_bearer_token.php) | Autenticação por token no cabeçalho `Authorization: Bearer`. |
| **199** | [`199_api_cors_headers.php`](file:///modulo-12-json-e-simulacao-api/199_api_cors_headers.php) | Configuração de cabeçalhos de permissão CORS para consumo front-end. |
| **200** | [`200_mini_api_rest_completa.php`](file:///modulo-12-json-e-simulacao-api/200_mini_api_rest_completa.php) | **Projeto Final:** Mini API RESTful completa com persistência em disco sem banco. |

</details>

---

## 💻 Exemplo de Uso da Mini API REST (Exercício 200)

Você pode testar o exercício **200** diretamente no seu terminal usando `cURL`:

### 1. Iniciar o Servidor
```bash
php -S localhost:8000
```

### 2. Buscar Lista de Tarefas (GET)
```bash
curl -X GET http://localhost:8000/modulo-12-json-e-simulacao-api/200_mini_api_rest_completa.php
```

*Resposta JSON:*
```json
{
  "status": 200,
  "data": [
    { "id": 1, "titulo": "Aprender PHP CLI", "concluido": true },
    { "id": 2, "titulo": "Construir 200 Exercícios", "concluido": true },
    { "id": 3, "titulo": "Publicar no GitHub", "concluido": false }
  ]
}
```

### 3. Adicionar Nova Tarefa (POST com JSON)
```bash
curl -X POST http://localhost:8000/modulo-12-json-e-simulacao-api/200_mini_api_rest_completa.php \
  -H "Content-Type: application/json" \
  -d '{"titulo": "Criar aula de Robótica com Micro:bit"}'
```

---

## 👨‍🏫 Sobre o Autor

<div align="center">

**Prof. Eduardo Junior Alcântara da Silva**  
*Desenvolvedor Full-Stack & Docente de Tecnologia*

Projetando experiências de aprendizado inovadoras que unem **Robótica Educacional**, **Lógica de Programação** e **Desenvolvimento de Software**.

[![GitHub](https://img.shields.io/badge/GitHub-Eduardo00073-181717?style=for-the-badge&logo=github)](https://github.com/Eduardo00073)

</div>

---

## 📜 Licença

Este repositório é distribuído sob a licença **MIT**. Você é livre para utilizar, estudar, modificar e compartilhar todo o material aqui contido.

<div align="center">
  <sub>Desenvolvido com ☕ café na cafeteira Genio S Plus e 🚀 paixão pelo ensino de tecnologia.</sub>
</div>

---

## ⭐ Gostou do projeto?

Se este material te ajudou, deixe uma estrela — isso ajuda outros desenvolvedores a encontrarem o repositório.

### 🔗 Outros projetos relacionados

📚 [Books API](https://github.com/Eduardo00073/books-api) — API REST em Spring Boot com JWT para gestão de livros.

🛢️ [SQL — Banco de Dados](https://github.com/Eduardo00073/sql-banco-de-dados) — scripts SQL do básico ao avançado.
