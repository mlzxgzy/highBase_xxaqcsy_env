FROM debian:13

RUN sed -i "s/deb.debian.org/mirrors.tuna.tsinghua.edu.cn/g" /etc/apt/sources.list.d/debian.sources && \
    apt update && \
    apt install -y curl apache2-utils sqlmap openssh-client && \
    apt clean && \
    apt autoclean && \
    rm -rf /var/lib/apt/* /tmp/* /var/tmp/*
CMD ["/bin/bash"]
