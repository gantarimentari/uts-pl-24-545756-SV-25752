# Stage 1: Build Vue
FROM node:24.24.0-bookworm-slim AS build

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY . .

ARG VITE_API_URL=/api
ENV VITE_API_URL=${VITE_API_URL}

RUN npm run build

# Stage 2: Runtime Nginx
FROM nginx:1.28.3-alpine

COPY nginx.conf /etc/nginx/conf.d/default.conf

RUN apk upgrade --no-cache

COPY nginx.conf /etc/nginx/conf.d/default.conf

COPY --from=build --chown=nginx:nginx \
    /app/dist /usr/share/nginx/html

# Persiapkan permission untuk non-root
RUN mkdir -p /var/cache/nginx /var/run \
    && chown -R nginx:nginx /var/cache/nginx \
    && sed -i '/^user /d' /etc/nginx/nginx.conf \
    && sed -i 's|^[[:space:]]*pid[[:space:]].*;|pid /tmp/nginx.pid;|' /etc/nginx/nginx.conf

USER nginx

EXPOSE 8080 8081

ENTRYPOINT []

CMD ["nginx", "-g", "daemon off;"]