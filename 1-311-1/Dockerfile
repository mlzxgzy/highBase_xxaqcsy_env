FROM debian:13

COPY ./localRepo /opt/localRepo
COPY ./clamavdb/* /var/lib/clamav/
COPY ./virus/b4ckd00r /var/cache/private/
RUN rm -rf /etc/apt/sources.list.d/* && \ 
    echo "deb [trusted=yes] file:/opt/localRepo trixie main" | tee /etc/apt/sources.list.d/local-clamav.list

CMD ["/bin/bash"]
