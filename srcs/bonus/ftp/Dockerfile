FROM debian:11.11-slim 

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install vsftpd -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/* &&\
    cp /etc/vsftpd.conf /etc/vsftpd.conf.bak


# Copy a custom vsftpd config file into the container
COPY ./config/vsftpd.conf /etc/vsftpd.conf

# Create FTP user and set password
RUN useradd -m ftpuser && \ echo "ftpuser:password" | chpasswd

# Set the working directory
WORKDIR /home/ftpuser

# Expose FTP port
# EXPOSE 20 21 21100-21110

# Start vsftpd
CMD ["/usr/sbin/vsftpd", "/etc/vsftpd.conf"]
