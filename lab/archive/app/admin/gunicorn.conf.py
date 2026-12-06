# gunicorn settings for the CAIRN Records Terminal.
bind = "0.0.0.0:8080"
workers = 2
# Load the app once in the master before forking: the admin DB is seeded
# exactly once, and every worker shares the same per-boot session key.
preload_app = True
accesslog = "-"
errorlog = "-"
proc_name = "cairn-terminal"
