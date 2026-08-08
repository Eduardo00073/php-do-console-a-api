# 🐘 PHP — Do Console à API (200 Exercícios Práticos)

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-blue.svg?style=for-the-badge)](LICENSE)
[![Exercícios](https://img.shields.io/badge/Exerc%C3%ADcios-200%2F200-brightgreen?style=for-the-badge)](https://github.com/Eduardo00073/php-do-console-a-api)

> **Autor:** Prof. Eduardo Junior Alcântara da Silva  
> **Foco:** Lógica de Programação, Robótica Educacional, Desenvolvimento Web e APIs REST em PHP (sem banco de dados).

---

## 📌 Sobre o Repositório

Este repositório é um **curso prático e evolutivo composto por 200 exercícios em PHP**, cuidadosamente estruturado para guiar desenvolvedores desde os conceitos fundamentais do terminal (CLI) até a construção de Web APIs RESTful completas.

Todos os exercícios foram elaborados com cenários reais e contextualizados com a trajetória do autor (aulas de robótica com Scratch, Micro:bit e Arduino, sistemas de AVA escolar, simulados da OBI, telemetria de motocicleta, desenvolvimento web e mais).

---

## 🗂️ Estrutura dos Módulos

```
php-do-console-a-api/
├── 📁 modulo-01-variaveis-e-tipos/          # 001–020 (CLI, tipos primitivos, operadores)
├── 📁 modulo-02-condicionais/               # 021–040 (if, else, switch, match)
├── 📁 modulo-03-lacos-de-repeticao/         # 041–060 (for, while, do-while, foreach)
├── 📁 modulo-04-arrays-e-listas/            # 061–080 (vetores, matrizes, funções de array)
├── 📁 modulo-05-funcoes/                    # 081–100 (funções, escopo, closures, callbacks)
├── 📁 modulo-06-strings-e-manipulacao/      # 101–115 (strlen, regex, sanitização, slugs)
├── 📁 modulo-07-html-e-php-web/             # 116–130 (templates HTML5, componentes, includes)
├── 📁 modulo-08-formularios-get-post/       # 131–145 ($_GET, $_POST, CSRF, validações)
├── 📁 modulo-09-cookies-e-sessoes/          # 146–160 (setcookie, $_SESSION, auth, cart)
├── 📁 modulo-10-arquivos-e-uploads/         # 161–175 (TXT, CSV, JSON, uploads, backups)
├── 📁 modulo-11-orientacao-a-objetos/       # 176–190 (Classes, herança, OOP, interfaces)
└── 📁 modulo-12-json-e-simulacao-api/       # 191–200 (JSON, endpoints REST, CRUD em memória)
```

---

## 🚀 Como Executar os Exercícios

### 1. Requisitos
- **PHP 8.0 ou superior** instalado na máquina.
- Git instalado (opcional, para clonar).

### 2. Executando Exercícios de Console (Módulos 01 a 06, 11)
Navegue até a pasta do módulo e rode via CLI:

```bash
php modulo-01-variaveis-e-tipos/001_hello_world_professor.php
```

### 3. Executando Exercícios Web e APIs (Módulos 07 a 10, 12)
Inicie o servidor embutido do PHP na raiz do projeto:

```bash
php -S localhost:8000
```

Abra o seu navegador e acesse:
`http://localhost:8000/modulo-07-html-e-php-web/116_intro_web_html_php.php`

---

## 📑 Lista Completa de Exercícios

<details>
<summary><b>Módulo 01 — Variáveis e Tipos (001–020)</b></summary>

- `001_hello_world_professor.php` — Primeiro contato com PHP via Console.
- `002_tipos_de_dados_robos.php` — Tipos primitivos (String, Int, Float, Bool).
- `003_operadores_aritmeticos_mt03.php` — Telemetria e manutenção da Yamaha MT-03.
- `004_concatenacao_e_interpolacao.php` — Concatenação vs interpolação de strings.
- `005_constantes_e_define.php` — Declaração e uso de constantes.
- `006_casting_e_conversao_tipos.php` — Conversão forçada de tipos de dados.
- `007_var_dump_e_debug.php` — Inspeção e depuração de variáveis.
- `008_escopo_de_variaveis.php` — Variáveis locais, globais e $GLOBALS.
- `009_calculadora_combustivel.php` — Custo estimado de viagem de moto.
- `010_conversao_medidas_pesca.php` — Conversão de metros, pés e libras em pesca.
- `011_doses_cafeteira.php` — Rendimento de reservatório da cafeteira Genio S Plus.
- `012_orcamento_acessorios.php` — Cálculos compostos de compras de periféricos.
- `013_tempo_conversao_pdf.php` — Estimativa de tempo de conversão Word → PDF.
- `014_contagem_ferramentas.php` — Inventário da caixa de ferramentas doméstica.
- `015_custo_pizza_fatia.php` — Rateio de custo por fatia de pizza.
- `016_score_ztype.php` — Cálculo de pontuação no minigame ZType.
- `017_proporcao_minecraft.php` — Razão de blocos no Minecraft Education.
- `018_conversao_temperatura.php` — Leitura e conversão de sensor DHT11/Arduino.
- `019_imc_calculadora.php` — Cálculo de IMC básico.
- `020_tempo_viagem_buser.php` — Previsão de horário de chegada em viagem de ônibus.
</details>

<details>
<summary><b>Módulo 02 — Condicionais (021–040)</b></summary>

- `021_troca_oleo_mt03.php` — Alerta de quilometragem para troca de óleo.
- `022_aprovacao_aluno_ava.php` — Validação de aprovação por nota e frequência.
- `023_sensor_temperatura_microbit.php` — Ações automatizadas baseadas em temperatura.
- `024_nivel_acesso_sistema.php` — Controle de permissão de acesso por perfil.
- `025_classificacao_obi.php` — Premiação em simulado de informática.
- `026_menu_ava_switch.php` — Menu interativo com a estrutura `switch`.
- `027_match_expression_desconto.php` — Aplicação de descontos com `match`.
- `028_verificacao_idade_gta.php` — Cálculo de idade e verificação etária.
- `029_nivel_ensino.php` — Roteamento pedagógico Fundamental I, II e Médio.
- `030_validador_senha.php` — Validação de critérios de segurança em senha.
- `031_semaforo_simulador.php` — Lógica de controle de semáforo Arduino.
- `032_classificacao_nota.php` — Conversão de nota numérica para conceito escolar.
- `033_dia_semana_escala.php` — Verificação de dias úteis e agenda semanal.
- `034_ano_bissexto.php` — Algoritmo completo de verificação de ano bissexto.
- `035_classificador_triangulo.php` — Classificação de triângulos (Equilátero, Isósceles, Escaleno).
- `036_desconto_progressivo.php` — Tabela de descontos progressivos por valor.
- `037_classificacao_imc.php` — Classificação detalhada de saúde segundo a OMS.
- `038_login_validador.php` — Validação estrita de login e senha no terminal.
- `039_detector_estacao.php` — Identificação de estação do ano via mês.
- `040_par_impar_positivo_negativo.php` — Classificação matemática de números.
</details>

<details>
<summary><b>Módulo 03 — Laços de Repetição (041–060)</b></summary>

- `041_contagem_regressiva_scratch.php` — Contagem regressiva com `for` decrescente.
- `042_gerando_avaliacoes.php` — Geração em lote de avaliações do 1º ao 9º ano.
- `043_esvaziando_copo_termico.php` — Simulação de consumo com `while`.
- `044_arremessos_pesca_dowhile.php` — Tentativas de pesca com `do-while`.
- `045_pinos_arduino.php` — Varredura de pinos digitais e PWM no Arduino.
- `046_cronograma_foreach.php` — Iteração de dicionário com `foreach`.
- `047_cuidados_pessoais_timer.php` — Contagem de tempo para rotina de cuidados.
- `048_coordenadas_minecraft.php` — Loops aninhados para gerar malha de coordenadas.
- `049_consumo_abracadeiras.php` — Baixa de estoque acumulada com interrupção `break`.
- `050_teste_mouse_cliques.php` — Teste de cliques duplos em periférico.
- `051_tabuada_completa.php` — Tabuada de multiplicação de 1 a 10.
- `052_somatorio_1_a_n.php` — Somatório numérico e validação pela fórmula de Gauss.
- `053_fibonacci.php` — Sequência de Fibonacci em loop.
- `054_adivinhacao_numero.php` — Minigame de adivinhação com tentativas.
- `055_piramide_asteriscos.php` — Desenho de padrões visuais com asteriscos.
- `056_fatorial.php` — Cálculo iterativo de fatorial.
- `057_conjecture_collatz.php` — Implementação do algoritmo da Conjectura de Collatz.
- `058_verificador_primo.php` — Teste de primalidade e busca de números primos.
- `059_inverter_numero.php` — Inversão matemática de dígitos.
- `060_relogio_digital.php` — Simulação de marcações de relógio digital 24h.
</details>

<details>
<summary><b>Módulo 04 — Arrays e Listas (061–080)</b></summary>

- `061_lista_pedido_lanche.php` — Manipulação de arrays indexados simples.
- `062_alunos_robotica.php` — Funções `array_push`, `array_pop`, `array_shift`, `array_unshift`.
- `063_equipamentos_setup.php` — Busca em arrays com `in_array` e `array_search`.
- `064_historico_manutencao_moto.php` — Registros em arrays associativos com chave de data.
- `065_motores_microbit.php` — Estruturas de configuração de hardware em arrays.
- `066_ordenacao_notas_obi.php` — Ranking e ordenação com `arsort`.
- `067_mesclar_turmas.php` — União e deduplicação de listas com `array_merge` e `array_unique`.
- `068_filtrar_modulos.php` — Filtragem funcional com `array_filter`.
- `069_transformar_array_map.php` — Mapeamento de dados com `array_map`.
- `070_sorteio_ferramenta.php` — Sorteios aleatórios com `array_rand` e `shuffle`.
- `071_pilha_lifo.php` — Implementação da estrutura de dados Pilha (LIFO).
- `072_fila_fifo.php` — Implementação da estrutura de dados Fila (FIFO).
- `073_matriz_bidimensional.php` — Processamento de matrizes 2D de notas.
- `074_contador_frequencia.php` — Contagem de respostas com `array_count_values`.
- `075_valores_unicos.php` — Remoção de duplicatas de lista de chamada.
- `076_buscar_substituir_array.php` — Atualização em lote de itens em lista.
- `077_paginacao_array_chunk.php` — Divisão de listas para paginação com `array_chunk`.
- `078_ficha_aluno_associativo.php` — Ficha cadastral em array associativo aninhado.
- `079_intersecao_arrays.php` — Comparação de conjuntos com `array_intersect` e `array_diff`.
- `080_carrinho_compras.php` — Cálculo de totalizadores em carrinho de compras.
</details>

<details>
<summary><b>Módulo 05 — Funções (081–100)</b></summary>

- `081_saudacao_vo_adelaide.php` — Funções simples com parâmetros e retorno.
- `082_gerador_certificado.php` — Formatação de certificados de conclusão.
- `083_adc_arduino.php` — Conversão de valores analógicos (ADC) para voltagem.
- `084_precisao_ztype.php` — Estatísticas de digitação com múltiplos retornos.
- `085_slug_url.php` — Conversão de títulos em URLs amigáveis.
- `086_timer_clareador.php` — Alertas de tempo decorrido em rotinas.
- `087_limpeza_texto_ia.php` — Sanitização de respostas de Inteligência Artificial.
- `088_distancia_3d_minecraft.php` — Cálculo de distância euclidiana 3D.
- `089_plantao_esposa.php` — Verificação de turnos de trabalho.
- `090_relatorio_ava.php` — Métricas de engajamento escolar para TCC.
- `091_fatorial_recursivo.php` — Fatorial usando recursividade.
- `092_parametros_default.php` — Uso de valores padrão em argumentos.
- `093_argumentos_variaveis.php` — Lista de argumentos dinâmicos com splat operator (`...`).
- `094_arrow_functions.php` — Sintaxe curta de funções com `fn() =>`.
- `095_callback_functions.php` — Passagem de funções como argumento.
- `096_closures.php` — Captura de contexto externo com `use()`.
- `097_funcao_retorna_funcao.php` — Padrão Factory para criação de funções.
- `098_formatador_data.php` — Formatação de datas em português por extenso.
- `099_formatador_moeda.php` — Conversão e formatação monetária (BRL / USD).
- `100_gerador_senhas.php` — Gerador configurável de senhas seguras.
</details>

<details>
<summary><b>Módulo 06 — Strings e Manipulação (101–115)</b></summary>

- `101_strlen_validacao.php` — Validação de comprimento com `mb_strlen`.
- `102_substr_extracoes.php` — Extração de partes de textos e extensões.
- `103_explode_implode.php` — Divisão e junção de strings.
- `104_busca_strpos.php` — Localização de termos com `strpos` e `str_contains`.
- `105_str_replace.php` — Substituição em massa com `str_replace`.
- `106_regex_basico.php` — Expressões regulares com `preg_match`.
- `107_validacao_email_regex.php` — Validação de e-mails com regex e `filter_var`.
- `108_formatacao_cpf.php` — Aplicação de máscara em CPF.
- `109_formatacao_telefone.php` — Aplicação de máscara em números de telefone.
- `110_sanitizacao_texto.php` — Limpeza contra ataques de injeção XSS.
- `111_slug_avancado.php` — Transliteração completa de acentos em slugs.
- `112_cifra_cesar.php` — Criptografia clássica Cifra de César.
- `113_contador_palavras.php` — Análise estatística detalhada de textos.
- `114_palindromo.php` — Verificação de palavras e frases palíndromas.
- `115_compressao_string.php` — Compressão e descompressão RLE (Run-Length Encoding).
</details>

<details>
<summary><b>Módulo 07 — HTML e PHP Web (116–130)</b></summary>

- `116_intro_web_html_php.php` — Integração de PHP com HTML5 semântico.
- `117_sintaxe_curta_echo.php` — Uso do short echo tag `<?= ?>`.
- `118_estruturas_alternativas_html.php` — Blocos `if/endif` e `foreach/endforeach` no HTML.
- `119_tabela_dinamica_produtos.php` — Renderização de tabela estilizada com PHP.
- `120_cards_grid_dinamico.php` — Grid de cards estilizados com Flexbox e PHP.
- `121_include_componentes.php` — Modularização de cabeçalho e rodapé.
- `122_require_versus_include.php` — Comportamento e diferenças de `require` vs `include`.
- `123_menu_navegacao_ativo.php` — Destaque dinâmico do item de menu ativo.
- `124_mensagens_alerta_flash.php` — Renderização de caixas de notificação estilizadas.
- `125_pagination_html_controls.php` — Controles visuais de paginação em HTML.
- `126_gerador_dashboard_widgets.php` — Dashboard com cartões de indicadores (KPIs).
- `127_selecao_options_dinamica.php` — Preenchimento dinâmico de marcações `<select>`.
- `128_timeline_eventos_html.php` — Linha do tempo visual de eventos com CSS.
- `129_badget_status_formatter.php` — Componentes inline para etiquetas de status.
- `130_galeria_imagens_grid.php` — Galeria de imagens de projetos com CSS Grid.
</details>

<details>
<summary><b>Módulo 08 — Formulários GET/POST (131–145)</b></summary>

- `131_formulario_get_pesca.php` — Captura de parâmetros via método GET.
- `132_formulario_post_seguranca.php` — Envio de informações via método POST.
- `133_calculadora_autonomia_form.php` — Form de simulação de autonomia de veículo.
- `134_cadastro_aluno_ava.php` — Validação server-side de campos de formulário.
- `135_pesquisa_multiplos_filtros.php` — Filtros múltiplos de pesquisa em formulário GET.
- `136_checkboxes_interesses.php` — Processamento de array de checkboxes (`name="itens[]"`).
- `137_radio_buttons_avaliaçao.php` — Processamento de opções exclusivas com radio buttons.
- `138_textarea_limite_caracteres.php` — Captura e sanitização de texto em `<textarea>`.
- `139_calculadora_score_ztype_web.php` — Form interativo de pontuação com feedback visual.
- `140_validacao_confirmacao_senha.php` — Validação de coincidência entre senha e confirmação.
- `141_multiplos_botoes_submit.php` — Identificação do botão submetido no formulário.
- `142_mascara_data_input.php` — Tratamento de entradas do tipo `<input type="date">`.
- `143_orcamento_ferramentas_form.php` — Orçamentador dinâmico de itens de ferramentas.
- `144_limpar_formulario_reset.php` — Preservação do valor preenchido nos inputs.
- `145_token_csrf_simulado.php` — Proteção contra ataques CSRF com token de validação.
</details>

<details>
<summary><b>Módulo 09 — Cookies e Sessões (146–160)</b></summary>

- `146_criando_cookies_tema.php` — Gravando cookies de preferência com `setcookie`.
- `147_lendo_cookies_tema.php` — Leitura de cookies com `$_COOKIE`.
- `148_excluindo_cookies.php` — Remoção de cookies por expiração no passado.
- `149_iniciando_sessoes.php` — Inicialização de sessões com `session_start()`.
- `150_verificando_sessao.php` — Proteção de páginas restritas com sessão.
- `151_encerrando_sessao.php` — Destruição completa de sessão (Logout).
- `152_carrinho_compras_sessao.php` — Carrinho de compras armazenado em `$_SESSION`.
- `153_contador_visitas_cookie.php` — Contador de acessos persistente no navegador.
- `154_historico_busca_sessao.php` — Armazenamento das últimas buscas na sessão.
- `155_timeout_sessao_inatividade.php` — Expiração automática por tempo de inatividade.
- `156_mensagens_flash_sessao.php` — Mensagens de notificação temporárias (Flash).
- `157_preferencias_idioma_cookie.php` — Alternância de idioma com suporte a cookies.
- `158_regravacao_sessao_id.php` — Regeneração de ID de sessão contra Session Fixation.
- `159_lembrar_me_login_cookie.php` — Funcionalidade "Lembrar meu usuário".
- `160_sessao_multietapas_wizard.php` — Formulário em passos (Wizard) usando sessão.
</details>

<details>
<summary><b>Módulo 10 — Arquivos e Uploads (161–175)</b></summary>

- `161_escrevendo_arquivo_txt.php` — Gravação em arquivos TXT com `file_put_contents`.
- `162_lendo_arquivo_txt.php` — Leitura de arquivos linha a linha com `file()`.
- `163_form_upload_simples.php` — Formulário de upload com `enctype="multipart/form-data"`.
- `164_processando_upload.php` — Validação de extensão, tamanho e salvamento do upload.
- `165_upload_multiplo_lote.php` — Recebimento e processamento de múltiplos arquivos.
- `166_gerador_e_leitor_csv.php` — Escrita e leitura de planilhas CSV com `fputcsv`.
- `167_leitura_arquivo_json.php` — Leitura e escrita de arquivos no formato JSON.
- `168_diretorio_listar_arquivos.php` — Leitura de conteúdos de diretórios com `scandir`.
- `169_excluindo_arquivos_unlink.php` — Remoção de arquivos com `unlink`.
- `170_download_forçado_headers.php` — Forçar download de arquivos com `Content-Disposition`.
- `171_contador_acessos_txt.php` — Contador global de acessos salvo em disco.
- `172_log_erros_customizado.php` — Registro de erros em arquivo `.log` customizado.
- `173_copiar_e_renomear_arquivos.php` — Manipulação de arquivos com `copy` e `rename`.
- `174_tamanho_e_permissoes.php` — Leitura de permissões de arquivo e tamanho.
- `175_gerador_backup_zip.php` — Criação de arquivos compactados ZIP com `ZipArchive`.
</details>

<details>
<summary><b>Módulo 11 — Orientação a Objetos (176–190)</b></summary>

- `176_classes_e_objetos_basico.php` — Declaração de classes e instanciação de objetos.
- `177_metodos_e_palavra_this.php` — Criação de métodos e referência `$this`.
- `178_construtores_e_destrutores.php` — Ciclo de vida com `__construct` e `__destruct`.
- `179_encapsulamento_getters_setters.php` — Modificadores de acesso `private` e encapsulamento.
- `180_herança_orientada_objetos.php` — Reutilização de código com herança (`extends`).
- `181_polimorfismo_sobrescrita.php` — Sobrescrita de métodos e comportamento polimórfico.
- `182_metodos_e_atributos_estaticos.php` — Atributos e métodos estáticos (`static` e `::`).
- `183_interfaces_contratos.php` — Definição de contratos com `interface` e `implements`.
- `184_classes_abstratas.php` — Abstração de classes e métodos com `abstract`.
- `185_traits_reuso_horizontal.php` — Reutilização de código horizontal com `trait`.
- `186_metodos_magicos_tostring.php` — Conversão de objetos em string com `__toString`.
- `187_tratamento_excecoes_try_catch.php` — Gerenciamento de exceções com `try/catch/throw`.
- `188_namespaces_organizacao.php` — Organização de classes em `namespaces`.
- `189_type_hinting_strict_types.php` — Tipagem estrita com `declare(strict_types=1)`.
- `190_padrao_dto_readonly.php` — Objetos DTO imutáveis com propriedades `readonly`.
</details>

<details>
<summary><b>Módulo 12 — JSON e Simulação de API (191–200)</b></summary>

- `191_json_encode_basico.php` — Conversão de arrays para JSON.
- `192_json_decode_array.php` — Conversão de strings JSON para arrays PHP.
- `193_endpoint_json_header.php` — Configuração do cabeçalho `Content-Type: application/json`.
- `194_api_simulada_alunos_get.php` — Endpoint REST GET com suporte a filtros URL.
- `195_api_post_receber_json.php` — Leitura de payload JSON enviado no corpo com `php://input`.
- `196_api_status_http_codes.php` — Respostas com códigos de status HTTP (200, 404, 500).
- `197_simulacao_crud_memoria.php` — Roteamento básico RESTful por métodos HTTP.
- `198_api_autenticacao_bearer_token.php` — Validação de token no cabeçalho `Authorization`.
- `199_api_cors_headers.php` — Configuração de cabeçalhos CORS para acesso cross-origin.
- `200_mini_api_rest_completa.php` — Mini API RESTful completa com persistência em JSON.
</details>

---

## 👨‍🏫 Autor

**Prof. Eduardo Junior Alcântara da Silva**  
*Desenvolvedor de Software & Docente de Robótica e Programação*

- **GitHub:** [@Eduardo00073](https://github.com/Eduardo00073)
- **Instituições:** Colégio XV de Abril | Fatec Jales

---

## 📄 Licença

Este projeto está sob a licença [MIT](LICENSE). Sinta-se à vontade para utilizar os exercícios para estudo, ensino ou base de projetos.
