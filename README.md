# Teste Técnico Bling - Exercícios de Programação

Este repositório contém a resolução de um desafio técnico realizado para o processo seletivo do Bling. O projeto é composto por exercícios de lógica, manipulação de estruturas de dados e consultas SQL, todos implementados em PHP puro e SQL.

## Estrutura do Projeto

```
app/
 ├── Apresentacao.php         # Interface de apresentação dos exercícios
 ├── bootstrap.php            # Autoload do Composer
 ├── Datas/
 │    └── IntervaloDatas.php  # Cálculo de dias entre datas
 ├── Estrutura/
 │    ├── Conjunto.php        # Operações com conjuntos
 │    ├── Grafo.php           # Manipulação de grafos
 │    ├── Texto.php           # Busca de subtexto em texto
 │    └── Vetor.php           # Manipulação de vetores
 └── Teste/
      ├── Exercicio01.php     # Rotação de arrays
      ├── Exercicio02.php     # Ordenação por grupo (pares/ímpares)
      ├── Exercicio03.php     # Intervalo entre datas
      ├── Exercicio04.php     # Combinação de trios
      ├── Exercicio05.php     # Busca de substring
      ├── Exercicio06.php     # (Reservado)
      └── Exercicio07.php     # Caminhos em grafos

data/
 ├── ddl.sql                      # Script de criação do banco (modelo entidade-relacionamento)
 ├── atores_em_filme.sql          # Consulta: atores de um filme
 ├── filmes_do_ator.sql           # Consulta: filmes de um ator em 2015
 ├── filmes_2015_ordenados.sql    # Consulta: filmes de 2015 ordenados por número de atores
 └── atores_trabalharam_diretor.sql # Consulta: atores que trabalharam com um diretor específico

vendor/
 └── ... (autoload do Composer)

index.php                         # Ponto de entrada do sistema

composer.json                     # Configuração do Composer
```

## Como Executar

1. **Pré-requisitos:**
   - PHP 7.0 ou superior instalado

2. **Instalação:**
   - Rode `composer install` para garantir o autoload (caso necessário)

3. **Execução:**
   - No terminal, execute:
     ```sh
     php index.php
     ```
   - Siga as instruções no terminal para escolher e executar cada exercício.

## Exercícios Implementados

- **Exercício 01:** Rotação de arrays
- **Exercício 02:** Ordenação por grupo (pares ascendente, ímpares descendente)
- **Exercício 03:** Cálculo do intervalo entre datas (considerando anos bissextos)
- **Exercício 04:** Combinação de trios simples sem repetição
- **Exercício 05:** Busca de substring em texto
- **Exercício 07:** Busca de caminhos em grafos

## Consultas SQL e Banco de Dados

Na pasta `data/` estão scripts SQL para consultas e criação do banco de dados, incluindo:
- Modelo entidade-relacionamento (vide arquivo `ddl.sql` e imagem do DER)
- Consultas para extração de informações sobre filmes, atores e diretores

![Modelo Entidade-Relacionamento](https://github.com/rafa625/teste-tecnico-bling/raw/main/data/modelo.png)

## Observações

- O projeto não utiliza frameworks, apenas PHP puro e Composer para autoload.
- O foco está na lógica de programação, manipulação de estruturas de dados e consultas SQL.
- O código foi desenvolvido como parte de um desafio técnico e pode ser utilizado como referência para estudos.

---

Desenvolvido por Rafael Oliveira.