# Teste Técnico — Desenvolvedor(a) Pleno (Full-stack)

Sistema de reserva de salas desenvolvido como parte do teste técnico, utilizando PHP, Yii Framework 1.x e MySQL.

## Como configurar e rodar localmente

Este projeto utiliza Docker para garantir um ambiente isolado e idêntico ao esperado.

1. Certifique-se de ter o **Docker** e **Docker Compose** instalados.
2. Na raiz do projeto, crie o arquivo `.env` com as variáveis de ambiente (ou copie do exemplo, se houver):
   ```env
   APP_PORT=8000
   DB_PORT=3306
   DB_DATABASE=yii_reservas
   DB_USERNAME=yii_user
   DB_PASSWORD=1234
   DB_ROOT_PASSWORD=root
   ```
3. Suba os containers:
   ```bash
   docker-compose up -d --build
   ```
4. Aguarde o MySQL inicializar (~10 segundos) e execute as migrations para criar as tabelas e inserir os dados de exemplo (seed):
   ```bash
   docker exec -it yii1_web bash -c "cd /var/www/html/protected && php yiic.php migrate --interactive=0"
   ```
   *(O parâmetro `--interactive=0` aplica as migrations automaticamente sem pedir confirmação)*

5. Acesse a aplicação no navegador:
   - **Home:** http://localhost:8000
   - **Gerenciar Reservas:** http://localhost:8000/index.php?r=reserva/admin

## 💻 Stack Utilizada
- **PHP:** 7.4 (Apache)
- **MySQL:** 5.7
- **Framework:** Yii 1.1.x
- **Infraestrutura:** Docker & Docker Compose

## 🧠 Decisões Técnicas e Regras de Negócio

1. **Validação de Sobreposição (Regra Principal):**
   - Implementada diretamente no **Model** (`Reserva.php`) através do validador customizado `checkOverlap`.
   - A lógica utiliza a condição SQL de interseção de intervalos: `inicio < :fim AND fim > :inicio`.
   - Filtra apenas reservas com `status = 'confirmada'`, garantindo que reservas canceladas não bloqueiem novos horários.
   - Ignora o próprio registro em caso de edição (`update`), evitando falso-positivo.
   - *Motivo:* Seguir o princípio "Fat Model, Skinny Controller", garantindo que a regra de negócio seja respeitada independentemente da origem da requisição (Web, Console ou futura API).

2. **Cancelamento de Reserva (Soft Delete):**
   - Implementado como alteração de status para `'cancelada'`, preservando o histórico.
   - O método `actionCancelar` no Controller utiliza `$model->save(false)` para bypassar as validações de sobreposição, já que apenas o status está sendo alterado.

3. **Tratamento de Datas no Frontend:**
   - Utilizada a combinação de inputs nativos HTML5 (`type="date"` e `type="time"`) com um script vanilla leve para concatenar os valores no formato `YYYY-MM-DD HH:MM:SS` esperado pelo MySQL.
   - O Model (`beforeValidate` e `afterFind`) gerencia a conversão bidirecional, mantendo o Controller totalmente limpo e a experiência do usuário consistente em todos os navegadores modernos.

4. **Migrations Separadas:**
   - Schema (`m240725_000001_create_tables`) e Seed (`m240725_000002_seed_data`) foram separados em arquivos distintos, seguindo as melhores práticas de versionamento de banco de dados e permitindo rollback seguro.

## O que faria diferente com mais tempo
- **Testes Automatizados:** Criar testes unitários (PHPUnit) cobrindo todos os cenários de sobreposição (contido, parcial, disjunto) e o comportamento de reservas canceladas.
- **Otimização de Banco de Dados:** Adicionar um índice composto na tabela `reserva`: `INDEX(sala_id, status, inicio, fim)` para tornar a query de validação de sobreposição extremamente rápida em bases de dados massivas.
- **Biblioteca de Datepicker:** Embora a solução HTML5 + JS funcione, em um projeto real de legado, integraria o `CJuiDatePicker` do próprio Yii para garantir 100% de compatibilidade com versões antigas do Safari/Firefox.
- **Camada de API:** Criar endpoints RESTful para permitir a integração com um frontend moderno (React/Vue), mantendo este Yii 1 como backend robusto.


##  Nota de transparência sobre o desenvolvimento
Para entregar o projeto dentro do prazo, utilizei o Qwen 3.7 Plus como ferramenta de apoio para auxiliar no uso do framework Yii 1, o core da lógica e as decisões técnicas foram definidos por mim. Também utilizei os princípios da Clean Architecture no desenvolvimento da solução.