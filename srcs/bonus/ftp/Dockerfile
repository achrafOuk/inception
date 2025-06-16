FROM debian:11.11-slim 

COPY ./tools/run.sh run.sh

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install vsftpd -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/* &&\
    mkdir -p /var/run/vsftpd/empty && \
    cp /etc/vsftpd.conf /etc/vsftpd.conf.bak &&\
    chmod +x run.sh


# Copy a custom vsftpd config file into the container
COPY ./config/vsftpd.conf /etc/vsftpd.conf

# Start vsftpd
CMD ["run.sh"]
