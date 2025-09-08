# Nguembu - Sistema de Reservas Online

Este projeto foi desenvolvido como **projeto final da Licenciatura em Informática e Multimédia** por **Virgílio Leitão**.  
O sistema consiste numa aplicação web para gestão e reservas de um espaço turístico, incluindo área de utilizador e painel de administração.

## 🚀 Funcionalidades

- Página inicial com apresentação da marca.
- Sistema de reservas online.
- Área de administração com:
  - Gestão de reservas.
  - Gestão de utilizadores/admins.
  - Gestão de mensagens de contacto.
- Design responsivo com HTML, CSS e JavaScript.
- Estrutura modular em PHP (componentes reutilizáveis).

## 🛠️ Tecnologias Utilizadas

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Base de Dados:** MySQL/MariaDB
- **Outros:** XAMPP/LAMP para ambiente local

## 📂 Estrutura do Projeto

```
ngumebu/
│── index.php
│── bookings.php
│── process_reservation.php
│── styles.css
│── admin/           # Área administrativa
│── components/      # Cabeçalhos, rodapés, conexão BD
│── assets/          # Imagens e logótipos
│── css/             # Estilos adicionais
│── js/              # Scripts JS
```

## ⚙️ Como Executar Localmente

1. Instalar [XAMPP](https://www.apachefriends.org/) ou [LAMP](https://ubuntu.com/server/docs/lamp-applications).
2. Copiar a pasta `ngumebu` para dentro do diretório `htdocs` (XAMPP) ou `/var/www/html/` (LAMP).
3. Criar uma base de dados no MySQL (ex: `ngumebu_db`).
4. Importar o ficheiro SQL (se disponível em `/components/connect.php` ou fornecido).
5. Configurar as credenciais de BD em `components/connect.php`.
6. Aceder ao projeto via navegador:
   ```
   http://localhost/ngumebu/
   ```

## 📖 Relatórios e Documentação

- [Relatório Projeto I](../Relarotio_virgilio_leitao_20120908_PorjetoI.pdf)
- [Relatório Projeto II](../Relarorio_virgilio_leitao_20120908_PorjetoII.pdf)
- [Apresentação Final](../Projeto_virgilio_leitao_20120908_Apresentacao.pdf)

## 👤 Autor

**Virgílio Leitão**  
Licenciado em Informática e Multimédia
# nguembu-reservas
# nguembu-reservas
