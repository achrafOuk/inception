FROM debian:11.11-slim 

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install vsftpd -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/* &&\
    mkdir -p /var/run/vsftpd/empty && \
    cp /etc/vsftpd.conf /etc/vsftpd.conf.bak


# Copy a custom vsftpd config file into the container
COPY ./config/vsftpd.conf /etc/vsftpd.conf

# Create FTP user and set password
RUN useradd -m $FTP_USER &&  echo "$FTP_USER:$FTP_PASSWRD" | chpasswd


# Start vsftpd
CMD ["/usr/sbin/vsftpd", "/etc/vsftpd.conf"]
