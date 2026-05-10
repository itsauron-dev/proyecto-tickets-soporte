# Usamos una imagen oficial de PHP con soporte para CLI
FROM php:8.2-cli

# Instalamos dependencias necesarias para pruebas (Git y Unzip)
RUN apt-get update && apt-get install -y git unzip

# Copiamos Composer para manejar dependencias (PHPUnit)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configuramos el directorio de trabajo
WORKDIR /app

# Copiamos los archivos del proyecto al contenedor
COPY . /app

# Exponemos el puerto 8000
EXPOSE 8000

# Comando para iniciar el servidor web integrado de PHP
CMD ["php", "-S", "0.0.0.0:8000"]