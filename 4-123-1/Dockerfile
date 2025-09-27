FROM debian:13

COPY ./localRepo /opt/localRepo
RUN rm -rf /etc/apt/sources.list.d/* && \ 
    echo "deb [trusted=yes] file:/opt/localRepo trixie main" | tee /etc/apt/sources.list.d/local-nmap.list

CMD ["/bin/bash"]
