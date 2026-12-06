# gunicorn settings for ROSTER webmail.
bind = "0.0.0.0:8025"
workers = 2
# Load the app once in the master before forking, so every worker shares
# the same per-boot session signing key (see app.py).
preload_app = True
accesslog = "-"
errorlog = "-"
proc_name = "roster-webmail"
