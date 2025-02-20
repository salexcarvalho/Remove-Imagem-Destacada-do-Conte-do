# Remove Imagem Destacada do Conteúdo

Este plugin para WordPress remove a primeira ocorrência da imagem destacada dentro do conteúdo do post. É especialmente útil quando o tema exibe automaticamente a imagem destacada e você deseja evitar a duplicação da imagem na área de conteúdo.

---

## Recursos

- **Remoção Automática:** Remove a primeira instância da imagem destacada presente no conteúdo do post.
- **Compatibilidade:** Funciona apenas em posts individuais (singular), garantindo que outros tipos de conteúdo não sejam afetados.
- **Integração com WordPress:** Utiliza os hooks e funções nativas do WordPress para identificar e remover a imagem.

---

## Instalação

1. **Upload do Plugin:**  
   - Copie a pasta do plugin para o diretório `/wp-content/plugins/` do seu site WordPress.

2. **Ativação:**  
   - No painel administrativo do WordPress, acesse **Plugins > Plugins Instalados** e ative o plugin "Remove Imagem Destacada do Conteúdo".

---

## Como Funciona

- **Detecção da Imagem Destacada:**  
  O plugin utiliza a função `get_post_thumbnail_id()` para obter o ID da imagem destacada do post e, em seguida, recupera a URL completa da imagem.

- **Remoção da Primeira Ocorrência:**  
  Com base na URL, é gerado um padrão de busca que identifica a tag `<img>` correspondente no conteúdo. A função `preg_replace()` remove apenas a primeira ocorrência encontrada.

- **Aplicação Condicional:**  
  A remoção é aplicada apenas em posts individuais, dentro do loop principal e quando a consulta é a principal (main query).

---

## Requisitos

- WordPress 4.0 ou superior.
- Plugin ativo apenas em posts (post type 'post').

---

## Contribuições

Contribuições são bem-vindas! Caso deseje melhorar o plugin:
- Envie pull requests.
- Reporte issues no repositório.

---

## Licença

Distribuído sob a licença GPL. Consulte o arquivo de licença para mais detalhes.

---

## Autor

**Sergio Alexandre de Carvalho**

Plugin desenvolvido para melhorar a apresentação de posts, removendo a duplicação da imagem destacada no conteúdo.
