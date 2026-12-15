# Console

- Ensure shell commands you launch follows this format: /bin/docker exec -it telegram-mermaid-app <binary> <args>
- Ensure artisan commands are run in the telegram-mermaid-app container using /bin/docker exec -it telegram-mermaid-app php
  /var/www/html/artisan <command> <args>
- Ensure npm commands are run in the telegram-mermaid-app container using /bin/docker exec -it telegram-mermaid-app npm <command> <args>
