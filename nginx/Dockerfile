FROM nginx:latest
# Копируем конфиг
COPY nginx.conf /etc/nginx/conf.d/default.conf
# Копируем статические страницы внутрь контейнера
COPY html/ /usr/share/nginx/html/
