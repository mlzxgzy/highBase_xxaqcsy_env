FROM debian:13

COPY ./dist /var/www/html
COPY ./start.sh /start.sh
RUN sed -i "s/deb.debian.org/mirrors.tuna.tsinghua.edu.cn/g" /etc/apt/sources.list.d/debian.sources && \
    apt update && \
    apt install -y curl php php-mysqli mariadb-server openssh-server && \
    echo "PermitRootLogin yes" >> /etc/ssh/sshd_config && \
    echo "PasswordAuthentication yes" >> /etc/ssh/sshd_config && \
    echo "root:root" | chpasswd && \
    /etc/init.d/mariadb start && \
    mysql < /var/www/html/db.sql && \
    rm -rf /var/www/html/db.sql && \
    /etc/init.d/apache2 start && \
    curl localhost/install.php && \
    apt clean && \
    apt autoclean && \
    rm -rf /var/lib/apt/* /tmp/* /var/tmp/*
EXPOSE 80
CMD ["/bin/bash","/start.sh"]
