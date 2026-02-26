# MVC

## O que é?
Padrão de Arquitetura de Software que componetiza o design de uma aplicação em 4 módulos principais: Front-controller, Controllers, Models e Views

### Front-Controller
- Ponto de entrada das requisições
- Verifica a rota e passa a requisição para o Controller adequado
- Inclui as dependências 

### Controllers
- Recebe a requisição e aplica a lógica adequada para aquela rota
- Utiliza as models
- Retorna as views

### Models
- Representação estrutrada das entidades da nossa aplicação

### Views
- Apresentação dos dados


## Ciclo de requisição
![](https://betterexplained.com/wp-content/uploads/rails/mvc-rails.png)