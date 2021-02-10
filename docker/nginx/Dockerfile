# Build image
FROM alpine AS builder

## Install system dependencies
RUN apk update && \
    apk add --no-cache npm

# Copy sources
WORKDIR /app
COPY . .

# Finale image
FROM nginx:1.17.5-alpine

# Copy nginx config
COPY ./docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Copy assets
COPY --from=builder /app/public /app/public
