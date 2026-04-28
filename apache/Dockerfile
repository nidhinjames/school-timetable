FROM httpd:2.4

# Enable required modules for PHP-FPM
RUN sed -i '/proxy_module/s/^#//g' /usr/local/apache2/conf/httpd.conf \
 && sed -i '/proxy_fcgi_module/s/^#//g' /usr/local/apache2/conf/httpd.conf \
 && sed -i '/rewrite_module/s/^#//g' /usr/local/apache2/conf/httpd.conf